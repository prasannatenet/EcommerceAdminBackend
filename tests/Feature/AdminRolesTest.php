<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_admin_can_create_role_and_assign_staff(): void
    {
        $owner = Admin::factory()->create();
        $this->actingAs($owner, 'admin')->post(route('admin.roles.store'), [
            'name' => 'Catalog Editor',
            'permissions' => ['products.view', 'products.manage'],
        ])->assertRedirect(route('admin.roles.index'));
        $role = AdminRole::query()->where('name', 'Catalog Editor')->firstOrFail();

        $this->get(route('admin.staff.users'))
            ->assertOk()
            ->assertSee(route('admin.staff.users.create'), false)
            ->assertSeeText('Add User')
            ->assertDontSee('name="admin_role_id"', false);

        $this->get(route('admin.staff.users.create'))
            ->assertOk()
            ->assertSee('value="'.$role->id.'"', false)
            ->assertSeeText('Catalog Editor');

        $this->post(route('admin.staff.store'), [
            'name' => 'Editor',
            'email' => 'editor@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'admin_role_id' => $role->id,
        ])->assertRedirect(route('admin.staff.users'));
        $this->assertDatabaseHas('admins', ['email' => 'editor@example.com', 'admin_role_id' => $role->id]);
        $this->post(route('admin.staff.store'), [
            'name' => 'Second Editor',
            'email' => 'second-editor@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'admin_role_id' => $role->id,
        ])->assertRedirect(route('admin.staff.users'));
        $this->assertDatabaseHas('admins', ['email' => 'second-editor@example.com', 'admin_role_id' => $role->id]);
        $this->get(route('admin.staff.users'))
            ->assertOk()
            ->assertSeeText('Editor')
            ->assertSeeText('Second Editor')
            ->assertSee(route('admin.staff.edit', Admin::query()->where('email', 'editor@example.com')->firstOrFail()), false);
        $this->get(route('admin.staff.admins'))->assertOk()->assertSeeText($owner->name);
        $editor = Admin::query()->where('email', 'editor@example.com')->firstOrFail();
        $this->actingAs($editor, 'admin')->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.orders.index'))->assertForbidden();
    }

    public function test_role_form_shows_every_available_permission(): void
    {
        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.roles.create'))
            ->assertOk()
            ->assertSeeText('Select all')
            ->assertSeeText('View only')
            ->assertSeeText('Clear');

        foreach (array_keys(config('admin_permissions')) as $area) {
            $response->assertSee('value="'.$area.'.view"', false)
                ->assertSee('value="'.$area.'.manage"', false);
        }
    }

    public function test_limited_staff_can_only_access_granted_areas(): void
    {
        $role = AdminRole::factory()->create(['permissions' => ['products.view']]);
        $staff = Admin::factory()->create(['admin_role_id' => $role->id]);
        $this->actingAs($staff, 'admin');

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.orders.index'))->assertForbidden();
        $this->get(route('admin.roles.index'))->assertForbidden();
        $this->get(route('admin.staff.admins'))->assertForbidden();
        $this->post(route('admin.products.store'), [])->assertForbidden();
        $this->get(route('admin.dashboard'))->assertDontSee(route('admin.roles.index'), false);
    }

    public function test_assigned_role_cannot_be_deleted(): void
    {
        $role = AdminRole::factory()->create();
        Admin::factory()->create(['admin_role_id' => $role->id]);
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->delete(route('admin.roles.destroy', $role))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('admin_roles', ['id' => $role->id]);
    }

    public function test_role_with_every_permission_is_listed_as_admin(): void
    {
        $permissions = collect(array_keys(config('admin_permissions')))
            ->flatMap(fn (string $area): array => [$area.'.view', $area.'.manage'])
            ->all();
        $role = AdminRole::factory()->create(['name' => 'Full Manager', 'permissions' => $permissions]);
        $manager = Admin::factory()->create(['name' => 'Full Manager Account', 'admin_role_id' => $role->id]);

        $this->assertTrue($manager->isFullAdmin());
        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.staff.admins'))
            ->assertOk()
            ->assertSeeText('Full Manager Account');
        $this->get(route('admin.staff.users'))->assertDontSeeText('Full Manager Account');
    }

    public function test_view_permission_does_not_allow_changes(): void
    {
        $role = AdminRole::factory()->create(['permissions' => ['customers.view']]);
        $customer = User::factory()->create();
        $this->actingAs(Admin::factory()->create(['admin_role_id' => $role->id]), 'admin');

        $this->get(route('admin.customers.index'))->assertOk();
        $this->put(route('admin.customers.update', $customer), [])->assertForbidden();
    }

    public function test_editing_a_role_changes_staff_access(): void
    {
        $role = AdminRole::factory()->create(['permissions' => ['products.view']]);
        $staff = Admin::factory()->create(['admin_role_id' => $role->id]);
        $owner = Admin::factory()->create();

        $this->actingAs($staff, 'admin')->get(route('admin.orders.index'))->assertForbidden();
        $this->actingAs($owner, 'admin')->put(route('admin.roles.update', $role), [
            'name' => $role->name,
            'permissions' => ['products.view', 'orders.view'],
        ])->assertRedirect(route('admin.roles.index'));
        $this->actingAs($staff->fresh(), 'admin')->get(route('admin.orders.index'))->assertOk();
    }
}
