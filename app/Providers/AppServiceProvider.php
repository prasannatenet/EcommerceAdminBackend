<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('customer-otp-request', fn (Request $request): Limit => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('customer-otp-verify', fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip()));

        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'scope')) {
            Setting::applyMailConfig();
        }

        ViewFacade::composer('components.admin.header', function (View $view): void {
            $adminId = Auth::guard('admin')->id();
            $photoPath = $adminId
                ? Setting::query()->where('scope', 'admin:'.$adminId)->where('key', 'photo_path')->value('value')
                : null;

            $view->with('adminPhotoUrl', filled($photoPath) ? asset('storage/'.$photoPath) : null);
        });

        ViewFacade::composer(['components.admin.sidebar', 'components.admin.settings-page', 'admin.auth.login'], function (View $view): void {
            $branding = Setting::query()->where('scope', 'shop')->whereIn('key', ['logo_path', 'favicon_path'])->pluck('value', 'key');

            $view->with('shopLogoUrl', filled($branding['logo_path'] ?? null) ? asset('storage/'.$branding['logo_path']) : null);
            $view->with('shopFaviconUrl', filled($branding['favicon_path'] ?? null) ? asset('storage/'.$branding['favicon_path']) : null);
        });

        ViewFacade::composer('components.admin.shop-name', function (View $view): void {
            $name = Setting::query()->where('scope', 'shop')->where('key', 'shop_name')->value('value');

            $view->with('shopName', filled($name) ? trim($name) : 'Sellzy');
        });

        ViewFacade::composer('components.frontend.favicon', function (View $view): void {
            $faviconPath = Setting::query()->where('scope', 'shop')->where('key', 'favicon_path')->value('value');

            $view->with('faviconUrl', filled($faviconPath) ? asset('storage/'.$faviconPath) : asset('frontend/images/favicon.ico'));
        });
    }
}
