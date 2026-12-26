<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function users(): View
    {
        return $this->index(false);
    }

    public function admins(): View
    {
        return $this->index(true);
    }

    public function create(): View
    {
        return view('admin.staff.form', [
            'admin' => new Admin,
            'roles' => AdminRole::query()->orderBy('name')->get(),
        ]);
    }

    public function edit(Admin $admin): View
    {
        return view('admin.staff.form', [
            'admin' => $admin,
            'roles' => AdminRole::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'admin_role_id' => ['required', Rule::exists('admin_roles', 'id')],
        ]);
        $admin = Admin::query()->create($data);

        return redirect()->route($admin->isFullAdmin() ? 'admin.staff.admins' : 'admin.staff.users')->with('success', 'Staff account created.');
    }

    public function update(Request $request, Admin $admin): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins')->ignore($admin)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'admin_role_id' => ['required', Rule::exists('admin_roles', 'id')],
        ]);
        if ($admin->is($request->user('admin'))) {
            $newRole = AdminRole::query()->findOrFail($data['admin_role_id']);
            $requiredPermissions = collect(array_keys(config('admin_permissions')))
                ->flatMap(fn (string $area): array => [$area.'.view', $area.'.manage'])
                ->all();

            if (array_diff($requiredPermissions, $newRole->permissions ?? []) !== []) {
                return back()->withErrors(['admin_role_id' => 'You cannot remove your own full admin access.']);
            }
        }
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $admin->update($data);

        return redirect()->route($admin->isFullAdmin() ? 'admin.staff.admins' : 'admin.staff.users')->with('success', 'Staff account updated.');
    }

    private function index(bool $fullAdmin): View
    {
        $admins = Admin::query()->with('role')->orderBy('name')->get()->filter(fn (Admin $admin): bool => $admin->isFullAdmin() === $fullAdmin);

        return view('admin.staff.index', [
            'admins' => $admins,
            'fullAdmin' => $fullAdmin,
        ]);
    }
}
