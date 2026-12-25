<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class EmailController extends Controller
{
    public function index(): View
    {
        $settings = Setting::mailSettings();
        $hasPassword = filled($settings['smtp_password'] ?? null);
        unset($settings['smtp_password']);

        return view('admin.email', [
            'settings' => $settings,
            'hasPassword' => $hasPassword,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'smtp_host' => ['required', 'string', 'max:255'],
            'smtp_port' => ['required', 'integer', 'between:1,65535'],
            'smtp_encryption' => ['required', Rule::in(['starttls', 'ssl', 'none'])],
            'smtp_username' => ['nullable', 'string', 'max:255'],
            'smtp_password' => ['nullable', 'string', 'max:2048'],
            'smtp_from_email' => ['required', 'email', 'max:255'],
            'smtp_from_name' => ['required', 'string', 'max:255'],
            'test_recipient_email' => ['nullable', 'required_if:send_test,1', 'email', 'max:255'],
            'send_test' => ['sometimes', 'boolean'],
        ]);

        foreach (['smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'smtp_from_email', 'smtp_from_name', 'test_recipient_email'] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['scope' => 'email', 'key' => $field],
                ['value' => $data[$field] === null ? null : (string) $data[$field]],
            );
        }

        if (filled($data['smtp_password'] ?? null)) {
            $password = Setting::query()->firstOrNew(['scope' => 'email', 'key' => 'smtp_password']);
            $password->mergeCasts(['value' => 'encrypted']);
            $password->value = $data['smtp_password'];
            $password->save();
        }

        Setting::applyMailConfig();

        if (($data['send_test'] ?? '0') === '1') {
            try {
                $this->sendTestMessage($data['test_recipient_email']);

                return redirect()->route('admin.email.index')->with('success', 'Email settings saved and test email sent.');
            } catch (Throwable $exception) {
                return redirect()->route('admin.email.index')->with('error', 'Email settings saved, but the test email failed: '.$exception->getMessage());
            }
        }

        return redirect()->route('admin.email.index')->with('success', 'Email settings saved.');
    }

    public function test(Request $request): JsonResponse
    {
        $data = $request->validate(['test_recipient_email' => ['required', 'email', 'max:255']]);

        if (blank(Setting::mailSettings()['smtp_host'] ?? null)) {
            return response()->json(['message' => 'Configure SMTP before sending a test email.'], 422);
        }

        Setting::applyMailConfig();

        try {
            $this->sendTestMessage($data['test_recipient_email']);

            return response()->json(['message' => 'Test email sent.']);
        } catch (Throwable $exception) {
            return response()->json(['message' => 'Test email failed: '.$exception->getMessage()], 502);
        }
    }

    private function sendTestMessage(string $recipient): void
    {
        Mail::raw('This is a test email from your store SMTP settings.', function (Message $message) use ($recipient): void {
            $message->to($recipient)->subject('SMTP configuration test');
        });
    }
}
