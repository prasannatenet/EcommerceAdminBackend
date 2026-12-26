<?php

namespace App\Models;

use App\Notifications\AdminResetPassword;
use Database\Factories\AdminFactory;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'admin_role_id'])]
#[Hidden(['password', 'remember_token'])]
class Admin extends Authenticatable
{
    /** @use HasFactory<AdminFactory> */
    use CanResetPassword, HasFactory, Notifiable;

    public function role(): BelongsTo
    {
        return $this->belongsTo(AdminRole::class, 'admin_role_id');
    }

    public function isFullAdmin(): bool
    {
        if ($this->admin_role_id === null) {
            return true;
        }

        $permissions = $this->role?->permissions ?? [];

        foreach (array_keys(config('admin_permissions')) as $area) {
            if (! in_array($area.'.view', $permissions, true) || ! in_array($area.'.manage', $permissions, true)) {
                return false;
            }
        }

        return true;
    }

    public function hasAdminPermission(string $permission): bool
    {
        return $this->isFullAdmin() || in_array($permission, $this->role?->permissions ?? [], true);
    }

    public function canViewAdminRoute(string $routeName): bool
    {
        $shortName = Str::after($routeName, 'admin.');

        if ($this->isFullAdmin() || in_array($shortName, ['dashboard', 'settings.general'], true)) {
            return true;
        }

        foreach (config('admin_permissions') as $area => $definition) {
            foreach ($definition['routes'] as $prefix) {
                if (Str::startsWith($shortName, $prefix)) {
                    return $this->hasAdminPermission($area.'.view') || $this->hasAdminPermission($area.'.manage');
                }
            }
        }

        return false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new AdminResetPassword($token));
    }
}
