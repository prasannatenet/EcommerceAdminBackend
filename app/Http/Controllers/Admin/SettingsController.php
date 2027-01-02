<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Setting;
use App\Support\GehnaCoinConversion;
use App\Support\WebpImage;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const GENERAL_FIELDS = ['phone', 'country', 'state', 'city', 'address', 'zip', 'company', 'role'];

    private const NOTIFICATIONS = ['order_updates', 'product_updates', 'customer_activity', 'inventory_alerts', 'promotions', 'security_alerts'];

    private const SHOP_FIELDS = ['shop_name', 'shop_slug', 'shop_phone', 'shop_email', 'shop_country', 'shop_state', 'shop_city', 'shop_zip', 'shop_description'];

    private const DAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    private const ORDER_SETTINGS = ['cash_on_delivery', 'online_payment', 'order_confirmation', 'order_notifications', 'returns', 'refund_requests'];

    public function general(Request $request): View
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $settings = $this->values('admin:'.$admin->id);

        return view('admin.settings.general', [
            'admin' => $admin,
            'settings' => $settings,
            'photoUrl' => filled($settings['photo_path'] ?? null) ? asset('storage/'.$settings['photo_path']) : null,
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        /** @var Admin $admin */
        $admin = $request->user('admin');
        $rules = [
            'full_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($admin->id)],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp,bmp,avif', 'max:3175'],
            'old_password' => ['required_with:new_password', 'current_password:admin'],
            'new_password' => ['sometimes', 'nullable', 'string', 'min:8', 'confirmed'],
            'new_password_confirmation' => ['sometimes', 'nullable', 'string'],
        ];
        foreach (self::GENERAL_FIELDS as $field) {
            $rules[$field] = ['sometimes', 'nullable', 'string', 'max:255'];
        }
        foreach (self::NOTIFICATIONS as $notification) {
            $rules['notify_'.$notification] = ['sometimes', 'boolean'];
        }
        $data = $request->validate($rules);

        if (filled($data['full_name'] ?? null)) {
            $admin->name = trim($data['full_name']);
        }
        if (filled($data['email'] ?? null)) {
            $admin->email = trim($data['email']);
        }
        if (filled($data['new_password'] ?? null)) {
            $admin->password = $data['new_password'];
        }
        if ($admin->isDirty()) {
            $admin->save();
        }

        $scope = 'admin:'.$admin->id;
        $this->saveValues($scope, $data, [...self::GENERAL_FIELDS, ...array_map(fn (string $name): string => 'notify_'.$name, self::NOTIFICATIONS)]);
        $this->saveImage($request, $scope, 'photo', 'photo_path');

        return redirect()->route('admin.settings.general')->with('success', 'General settings saved.');
    }

    public function shop(): View
    {
        $settings = $this->values('shop');

        return view('admin.settings.shop', [
            'settings' => $settings,
            'logoUrl' => filled($settings['logo_path'] ?? null) ? asset('storage/'.$settings['logo_path']) : null,
            'faviconUrl' => filled($settings['favicon_path'] ?? null) ? asset('storage/'.$settings['favicon_path']) : null,
        ]);
    }

    public function updateShop(Request $request): RedirectResponse
    {
        $rules = [
            'shop_email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'shop_description' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'logo' => $this->brandingImageRules(),
            'favicon' => $this->brandingImageRules(),
        ];
        foreach (array_diff(self::SHOP_FIELDS, ['shop_email', 'shop_description']) as $field) {
            $rules[$field] = ['sometimes', 'nullable', 'string', 'max:255'];
        }
        foreach (self::DAYS as $day) {
            $rules["hours_{$day}_open"] = ['sometimes', 'boolean'];
            $rules["hours_{$day}_start"] = ['sometimes', 'nullable', 'date_format:H:i'];
            $rules["hours_{$day}_end"] = ['sometimes', 'nullable', 'date_format:H:i'];
        }
        foreach (self::ORDER_SETTINGS as $name) {
            $rules['order_'.$name] = ['sometimes', 'boolean'];
        }
        $data = $request->validate($rules);
        $fields = [...self::SHOP_FIELDS];
        foreach (self::DAYS as $day) {
            array_push($fields, "hours_{$day}_open", "hours_{$day}_start", "hours_{$day}_end");
        }
        foreach (self::ORDER_SETTINGS as $name) {
            $fields[] = 'order_'.$name;
        }
        $this->saveValues('shop', $data, $fields);
        $this->saveImage($request, 'shop', 'logo', 'logo_path');
        $this->saveImage($request, 'shop', 'favicon', 'favicon_path');

        return redirect()->route('admin.settings.shop')->with('success', 'Shop settings saved.');
    }

    public function delivery(): View
    {
        return view('admin.settings.delivery', [
            'settings' => $this->values('shop'),
            'coinsPerRupeeOptions' => GehnaCoinConversion::COINS_PER_RUPEE_OPTIONS,
        ]);
    }

    public function updateDelivery(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_charge' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'coins_per_rupee' => ['required', 'integer', Rule::in(GehnaCoinConversion::COINS_PER_RUPEE_OPTIONS)],
        ]);

        $this->saveValues('shop', $data, ['shipping_charge', 'free_shipping_threshold', 'coins_per_rupee']);

        return redirect()->route('admin.settings.delivery')->with('success', 'Delivery and coin settings saved.');
    }

    /** @return array<string, string|null> */
    private function values(string $scope): array
    {
        return Setting::query()->where('scope', $scope)->pluck('value', 'key')->all();
    }

    /** @param array<string, mixed> $data
     * @param  array<int, string>  $fields
     */
    private function saveValues(string $scope, array $data, array $fields): void
    {
        foreach ($fields as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['scope' => $scope, 'key' => $field],
                ['value' => $data[$field] === null ? null : (string) $data[$field]],
            );
        }
    }

    private function saveImage(Request $request, string $scope, string $input, string $key): void
    {
        if (! $request->hasFile($input)) {
            return;
        }

        $path = WebpImage::store($request->file($input), 'settings');

        $setting = Setting::query()->firstOrNew(['scope' => $scope, 'key' => $key]);
        $oldPath = $setting->value;
        $setting->value = $path;
        $setting->save();

        if (filled($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    /** @return array<int, mixed> */
    private function brandingImageRules(): array
    {
        return [
            'sometimes', 'nullable',
            'mimes:ico,jpg,jpeg,png,bmp,gif,webp,avif',
            'extensions:ico,jpg,jpeg,png,bmp,gif,webp,avif',
            'max:3175',
            function (string $attribute, mixed $value, Closure $fail): void {
                if ($value instanceof UploadedFile && @getimagesize($value->getRealPath()) === false) {
                    $fail("The {$attribute} must be a valid image.");
                }
            },
        ];
    }
}
