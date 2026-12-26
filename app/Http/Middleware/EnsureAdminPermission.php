<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $routeName = Str::after((string) $request->route()?->getName(), 'admin.');

        if ($admin->isFullAdmin() || in_array($routeName, ['dashboard', 'logout', 'settings.general', 'settings.general.update'], true)) {
            return $next($request);
        }

        if ($request->isMethod('GET')) {
            abort_unless($admin->canViewAdminRoute('admin.'.$routeName), 403);

            return $next($request);
        }

        foreach (config('admin_permissions') as $area => $definition) {
            foreach ($definition['routes'] as $prefix) {
                if (Str::startsWith($routeName, $prefix)) {
                    abort_unless($admin->hasAdminPermission($area.'.manage'), 403);

                    return $next($request);
                }
            }
        }

        abort(403);
    }
}
