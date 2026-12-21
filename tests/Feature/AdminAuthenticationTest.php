<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Notifications\AdminResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_and_open_the_protected_dashboard(): void
    {
        $admin = Admin::factory()->create(['password' => 'admin-password-123']);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password-123',
            'remember' => '1',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get(route('admin.dashboard'))->assertOk()->assertSeeText('Total Sales')->assertSeeText($admin->name);
    }

    public function test_invalid_admin_credentials_are_rejected(): void
    {
        $admin = Admin::factory()->create();

        $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'incorrect-password',
        ])->assertRedirect(route('admin.login'))->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_guest_is_redirected_away_from_the_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_signed_in_admin_is_redirected_from_login_to_dashboard(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_sign_out(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
    }

    public function test_admin_can_request_a_password_reset_link(): void
    {
        Notification::fake();
        $admin = Admin::factory()->create();

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($admin, AdminResetPassword::class);
        $this->assertDatabaseHas('admin_password_reset_tokens', ['email' => $admin->email]);
    }

    public function test_admin_can_reset_password_with_a_valid_token(): void
    {
        $admin = Admin::factory()->create();
        $token = Password::broker('admins')->createToken($admin);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $admin->email,
            'password' => 'a-new-secure-password',
            'password_confirmation' => 'a-new-secure-password',
        ])->assertRedirect(route('admin.login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check('a-new-secure-password', $admin->fresh()->password));
        $this->assertDatabaseMissing('admin_password_reset_tokens', ['email' => $admin->email]);
    }
}
