<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminRoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', ['roles' => AdminRole::query()->withCount('admins')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new AdminRole, 'areas' => config('admin_permissions')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        AdminRole::query()->create($data);

        return redirect()->route('admin.roles.index')->with('success', 'Role created.');
    }

    public function edit(AdminRole $role): View
    {
        return view('admin.roles.form', ['role' => $role, 'areas' => config('admin_permissions')]);
    }

    public function update(Request $request, AdminRole $role): RedirectResponse
    {
        $data = $this->validated($request, $role);
        $requiredPermissions = collect(array_keys(config('admin_permissions')))
            ->flatMap(fn (string $area): array => [$area.'.view', $area.'.manage'])
            ->all();

        if ($request->user('admin')->admin_role_id === $role->id && array_diff($requiredPermissions, $data['permissions']) !== []) {
            return back()->withErrors(['permissions' => 'You cannot remove your own full admin access.']);
        }

        $role->update($data);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated.');
    }

    public function destroy(AdminRole $role): RedirectResponse
    {
        if ($role->admins()->exists()) {
            return back()->with('error', 'Move staff to another role before deleting this role.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }

    /** @return array{name: string, permissions: array<int, string>} */
    private function validated(Request $request, ?AdminRole $role = null): array
    {
        $permissions = collect(array_keys(config('admin_permissions')))
            ->flatMap(fn (string $area): array => [$area.'.view', $area.'.manage'])
            ->all();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('admin_roles', 'name')->ignore($role)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($permissions)],
        ]);
        $data['permissions'] = array_values(array_unique($data['permissions'] ?? []));

        return $data;
    }
}
