<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\WhatsAppOtpSender;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class WhatsAppController extends Controller
{
    public function index(): View
    {
        $settings = Setting::whatsAppSettings();
        $hasToken = filled($settings['access_token'] ?? null);
        unset($settings['access_token']);

        return view('admin.whatsapp', compact('settings', 'hasToken'));
    }

    public function update(Request $request, WhatsAppOtpSender $sender): RedirectResponse
    {
        $data = $request->validate([
            'enabled' => ['required', 'boolean'],
            'provider_name' => ['required', 'string', 'max:100'],
            'provider_api_base_url' => ['required', 'url', 'starts_with:https://', 'max:255'],
            'business_account_id' => ['nullable', 'regex:/^[0-9]+$/', 'max:40'],
            'phone_number_id' => ['required', 'regex:/^[0-9]+$/', 'max:40'],
            'template_name' => ['required', 'regex:/^[a-z0-9_]+$/', 'max:255'],
            'order_confirmation_template_name' => ['sometimes', 'required', 'regex:/^[a-z0-9_]+$/', 'max:255'],
            'order_confirmation_image' => ['nullable', 'string', 'max:2048'],
            'template_language' => ['required', 'regex:/^[a-z]{2,3}(?:_[A-Z]{2})?$/', 'max:12'],
            'access_token' => ['nullable', 'string', 'max:4096'],
            'test_number' => ['nullable', 'required_if:send_test,1', 'required_if:send_order_test,1', 'regex:/^\+?[1-9][0-9]{6,14}$/'],
            'order_test_image' => ['nullable', 'required_if:send_order_test,1', 'string', 'max:2048'],
            'order_test_body_values' => ['nullable', 'required_if:send_order_test,1', 'string', 'max:2000'],
            'order_test_button_url_value' => ['nullable', 'string', 'max:512'],
            'send_test' => ['sometimes', 'boolean'],
            'send_order_test' => ['sometimes', 'boolean'],
        ]);

        if (blank($data['access_token'] ?? null) && blank(Setting::whatsAppSettings()['access_token'] ?? null)) {
            return back()->withErrors(['access_token' => 'An access token is required for the first setup.'])->withInput();
        }

        $data['order_confirmation_template_name'] ??= 'order_confirmation_list';

        foreach (['order_confirmation_image', ...($request->boolean('send_order_test') ? ['order_test_image'] : [])] as $imageKey) {
            $imageReference = $data[$imageKey] ?? '';
            if ($imageReference === '') {
                continue;
            }
            $imageHost = parse_url($imageReference, PHP_URL_HOST);
            $isMediaId = preg_match('/^[0-9]+$/', $imageReference) === 1;
            $isPublicHttpsUrl = filter_var($imageReference, FILTER_VALIDATE_URL)
                && parse_url($imageReference, PHP_URL_SCHEME) === 'https'
                && is_string($imageHost)
                && strtolower($imageHost) !== 'localhost'
                && (filter_var($imageHost, FILTER_VALIDATE_IP) === false || filter_var($imageHost, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE));

            if (! $isMediaId && ! $isPublicHttpsUrl) {
                return back()->withErrors([$imageKey => 'Enter a public HTTPS image URL or an uploaded Meta media ID. Localhost and private network images cannot be sent.'])->withInput();
            }
        }

        foreach (['enabled', 'provider_name', 'provider_api_base_url', 'business_account_id', 'phone_number_id', 'template_name', 'order_confirmation_template_name', 'order_confirmation_image', 'template_language', 'test_number'] as $key) {
            Setting::query()->updateOrCreate(['scope' => 'whatsapp', 'key' => $key], ['value' => (string) ($key === 'provider_api_base_url' ? rtrim($data[$key], '/') : ($data[$key] ?? ''))]);
        }

        if (filled($data['access_token'] ?? null)) {
            $token = Setting::query()->firstOrNew(['scope' => 'whatsapp', 'key' => 'access_token']);
            $token->mergeCasts(['value' => 'encrypted']);
            $token->value = $data['access_token'];
            $token->save();
        }

        if ($request->boolean('send_test')) {
            try {
                $sender->send($data['test_number'], (string) random_int(100000, 999999), false);

                return redirect()->route('admin.whatsapp.index')->with('success', 'WhatsApp settings saved and test message sent.');
            } catch (RuntimeException $exception) {
                report($exception);

                return redirect()->route('admin.whatsapp.index')->with('error', 'WhatsApp settings saved, but the test message failed: '.$exception->getMessage());
            } catch (Throwable $exception) {
                report($exception);

                return redirect()->route('admin.whatsapp.index')->with('error', 'WhatsApp settings saved, but the provider connection failed. Check the API URL and server logs.');
            }
        }

        if ($request->boolean('send_order_test')) {
            $bodyValues = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $data['order_test_body_values'] ?? '') ?: []), fn (string $value): bool => $value !== ''));
            if (count($bodyValues) !== 4) {
                return back()->withErrors(['order_test_body_values' => 'Enter exactly four order confirmation body values, one per line.'])->withInput();
            }

            try {
                $sender->sendOrderConfirmationTest($data['test_number'], $data['order_test_image'], $bodyValues, $data['order_test_button_url_value'] ?? null);

                return redirect()->route('admin.whatsapp.index')->with('success', 'WhatsApp settings saved and order confirmation test accepted by the provider. Delivery is not yet confirmed.');
            } catch (RuntimeException $exception) {
                report($exception);

                return redirect()->route('admin.whatsapp.index')->with('error', 'WhatsApp settings saved, but the order confirmation test failed: '.$exception->getMessage());
            } catch (Throwable $exception) {
                report($exception);

                return redirect()->route('admin.whatsapp.index')->with('error', 'WhatsApp settings saved, but the provider connection failed. Check the API URL and server logs.');
            }
        }

        return redirect()->route('admin.whatsapp.index')->with('success', 'WhatsApp settings saved.');
    }
}
