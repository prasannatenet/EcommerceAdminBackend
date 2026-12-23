<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\PaymentProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminPaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_all_saved_providers_and_add_button(): void
    {
        PaymentProvider::factory()->create(['name' => 'Bank transfer', 'slug' => 'bank-transfer']);

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.payment-methods.index'))
            ->assertOk()
            ->assertSeeText('Cash on Delivery')
            ->assertSeeText('Razorpay')
            ->assertSeeText('Bank transfer')
            ->assertSeeText('Add payment provider')
            ->assertSee(route('admin.payment-methods.create'), false);

        $this->assertTrue(PaymentProvider::query()->where('slug', 'cod')->firstOrFail()->is_active);
        $this->assertFalse(PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail()->is_active);
    }

    public function test_guest_cannot_change_payment_methods(): void
    {
        $this->get(route('admin.payment-methods.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.payment-methods.create'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.payment-methods.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_add_a_custom_provider_with_encrypted_secrets(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.payment-methods.create'))->assertOk()->assertSeeText('Add provider');

        $this->post(route('admin.payment-methods.store'), [
            'name' => 'Bank transfer',
            'slug' => 'bank-transfer',
            'public_key' => 'public-value',
            'secret_key' => 'private-key-value',
            'webhook_secret' => 'webhook-secret-value',
            'is_active' => '1',
        ])->assertRedirect();

        $provider = PaymentProvider::query()->where('slug', 'bank-transfer')->firstOrFail();
        $this->assertTrue($provider->is_active);
        $this->assertSame('private-key-value', $provider->secret_key);
        $this->assertNotSame('private-key-value', DB::table('payment_providers')->where('id', $provider->id)->value('secret_key'));

        $this->get(route('admin.payment-methods.edit', $provider))
            ->assertOk()
            ->assertDontSee('private-key-value')
            ->assertDontSee('webhook-secret-value');
    }

    public function test_razorpay_requires_keys_before_it_can_be_enabled(): void
    {
        $razorpay = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->patch(route('admin.payment-methods.status', $razorpay), ['is_active' => '1'])
            ->assertSessionHasErrors('is_active');

        $this->put(route('admin.payment-methods.update', $razorpay), [
            'name' => 'Razorpay',
            'slug' => 'razorpay',
            'public_key' => 'rzp_test_public',
            'is_active' => '1',
        ])->assertSessionHasErrors('is_active');

        $this->assertFalse($razorpay->fresh()->is_active);
    }

    public function test_admin_can_enable_razorpay_with_checkout_keys_without_a_webhook_secret(): void
    {
        $razorpay = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->put(route('admin.payment-methods.update', $razorpay), [
                'name' => 'Razorpay',
                'slug' => 'razorpay',
                'public_key' => 'rzp_test_public',
                'secret_key' => 'rzp_test_secret',
                'webhook_secret' => '',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('success');

        $this->assertTrue($razorpay->fresh()->isReady());
        $this->assertNull($razorpay->fresh()->webhook_secret);
    }

    public function test_admin_can_configure_razorpayx_payouts_separately_from_checkout(): void
    {
        $razorpay = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->put(route('admin.payment-methods.update', $razorpay), [
                'name' => 'Razorpay',
                'slug' => 'razorpay',
                'environment' => 'live',
                'payout_environment' => 'test',
                'is_active' => '0',
                'payouts_active' => '1',
                'payout_public_key' => 'rzpx_test_public',
                'payout_secret_key' => 'rzpx_test_secret',
                'payout_webhook_secret' => 'rzpx_webhook_secret',
                'payout_account_number' => '1234567890123456',
            ])
            ->assertRedirect(route('admin.payment-methods.index'))
            ->assertSessionHas('success');

        $razorpay->refresh();
        $this->assertFalse($razorpay->is_active);
        $this->assertFalse($razorpay->isReady());
        $this->assertTrue($razorpay->isPayoutReady());
        $this->assertSame('live', $razorpay->environment);
        $this->assertSame('test', $razorpay->payout_environment);
        $this->assertSame('rzpx_test_secret', $razorpay->payout_secret_key);
        $this->assertNotSame('rzpx_test_secret', DB::table('payment_providers')->where('id', $razorpay->id)->value('payout_secret_key'));
        $this->assertNotSame('1234567890123456', DB::table('payment_providers')->where('id', $razorpay->id)->value('payout_account_number'));
        $this->assertArrayNotHasKey('payout_secret_key', $razorpay->toArray());
        $this->assertArrayNotHasKey('payout_account_number', $razorpay->toArray());
        $this->get(route('admin.payment-methods.edit', $razorpay))
            ->assertOk()
            ->assertSeeText('Outbound refunds / payouts')
            ->assertSeeText('Payout environment');
    }

    public function test_admin_can_edit_a_provider_and_keep_existing_secrets(): void
    {
        $razorpay = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $razorpay->update(['public_key' => 'rzp_test_public', 'secret_key' => 'saved-secret', 'webhook_secret' => 'saved-webhook']);

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->put(route('admin.payment-methods.update', $razorpay), [
                'name' => 'Razorpay Payments',
                'slug' => 'razorpay',
                'public_key' => 'rzp_test_public',
                'secret_key' => '',
                'webhook_secret' => '',
                'is_active' => '1',
            ])->assertRedirect(route('admin.payment-methods.index'));

        $this->assertSame('saved-secret', $razorpay->fresh()->secret_key);
        $this->assertSame('saved-webhook', $razorpay->fresh()->webhook_secret);
        $this->assertTrue($razorpay->fresh()->isReady());
    }

    public function test_admin_can_toggle_and_delete_a_custom_provider(): void
    {
        $provider = PaymentProvider::factory()->create(['slug' => 'bank-transfer', 'is_active' => true]);

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->patch(route('admin.payment-methods.status', $provider), ['is_active' => '0'])->assertRedirect();
        $this->assertFalse($provider->fresh()->is_active);

        $this->delete(route('admin.payment-methods.destroy', $provider))->assertRedirect(route('admin.payment-methods.index'));
        $this->assertDatabaseMissing('payment_providers', ['id' => $provider->id]);
    }

    public function test_builtin_providers_cannot_be_deleted_or_renamed_by_slug(): void
    {
        $cod = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->delete(route('admin.payment-methods.destroy', $cod))->assertSessionHasErrors('provider');
        $this->put(route('admin.payment-methods.update', $cod), [
            'name' => 'Cash on Delivery',
            'slug' => 'cash',
            'is_active' => '1',
        ])->assertSessionHasErrors('slug');

        $this->assertDatabaseHas('payment_providers', ['id' => $cod->id, 'slug' => 'cod']);
    }
}
