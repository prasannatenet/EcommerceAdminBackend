<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Faq;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_faqs(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->get(route('admin.faqs.create'))->assertOk();
        $this->actingAs($admin, 'admin')->post(route('admin.faqs.store'), [
            'question' => 'How long?', 'answer' => 'Two days.', 'sort_order' => 3, 'is_active' => 1,
        ])->assertRedirect(route('admin.faqs.index'));
        $faq = Faq::query()->firstOrFail();
        $this->actingAs($admin, 'admin')->get(route('admin.faqs.edit', $faq))->assertOk();
        $this->actingAs($admin, 'admin')->put(route('admin.faqs.update', $faq), [
            'question' => 'How soon?', 'answer' => 'Three days.', 'sort_order' => 2,
        ])->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseHas('faqs', ['id' => $faq->id, 'question' => 'How soon?', 'is_active' => 0]);
        $this->actingAs($admin, 'admin')->delete(route('admin.faqs.destroy', $faq))->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_admin_can_manage_testimonials_and_validation_rejects_invalid_rating(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->post(route('admin.testimonials.store'), [
            'name' => 'Customer', 'content' => 'Great service', 'rating' => 6,
        ])->assertSessionHasErrors('rating');
        $this->actingAs($admin, 'admin')->post(route('admin.testimonials.store'), [
            'name' => 'Customer', 'content' => 'Great service', 'rating' => 4.5, 'is_active' => 1,
        ])->assertRedirect(route('admin.testimonials.index'));
        $testimonial = Testimonial::query()->firstOrFail();
        $this->actingAs($admin, 'admin')->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Customer', 'content' => 'Updated', 'rating' => 5,
        ])->assertRedirect(route('admin.testimonials.index'));
        $this->actingAs($admin, 'admin')->delete(route('admin.testimonials.destroy', $testimonial))->assertRedirect(route('admin.testimonials.index'));
    }
}
