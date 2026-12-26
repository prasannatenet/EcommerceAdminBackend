<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class WhatsAppOtpSender
{
    public function send(string $phone, string $code, bool $requireEnabled = true): void
    {
        $settings = Setting::whatsAppSettings();
        if (($requireEnabled && ($settings['enabled'] ?? '0') !== '1') || blank($settings['access_token'] ?? null) || blank($settings['phone_number_id'] ?? null) || blank($settings['template_name'] ?? null) || blank($settings['template_language'] ?? null)) {
            throw new RuntimeException('WhatsApp OTP is not enabled or configured.');
        }

        $this->sendTemplate($phone, $settings, $settings['template_name'], [
            ['type' => 'body', 'parameters' => [['type' => 'text', 'text' => $code]]],
            ['type' => 'button', 'sub_type' => 'url', 'index' => '0', 'parameters' => [['type' => 'text', 'text' => $code]]],
        ], [$code]);
    }

    /** @param list<string> $bodyValues */
    public function sendOrderConfirmationTest(string $phone, string $imageReference, array $bodyValues, ?string $buttonUrlValue = null): void
    {
        $settings = Setting::whatsAppSettings();
        if (blank($settings['access_token'] ?? null) || blank($settings['phone_number_id'] ?? null) || blank($settings['order_confirmation_template_name'] ?? null) || blank($settings['template_language'] ?? null)) {
            throw new RuntimeException('WhatsApp order confirmation is not configured.');
        }

        $image = filter_var($imageReference, FILTER_VALIDATE_URL)
            ? ['link' => $imageReference]
            : ['id' => $imageReference];
        $components = [
            ['type' => 'header', 'parameters' => [['type' => 'image', 'image' => $image]]],
            ['type' => 'body', 'parameters' => array_map(fn (string $value): array => ['type' => 'text', 'text' => $value], $bodyValues)],
        ];

        if (filled($buttonUrlValue)) {
            $components[] = ['type' => 'button', 'sub_type' => 'url', 'index' => '0', 'parameters' => [['type' => 'text', 'text' => $buttonUrlValue]]];
        }

        $this->sendTemplate($phone, $settings, $settings['order_confirmation_template_name'], $components, array_merge([$imageReference], $bodyValues, [$buttonUrlValue ?? '']), true);
    }

    /**
     * @param  array<string, string|null>  $settings
     * @param  list<array<string, mixed>>  $components
     * @param  list<string>  $sensitiveValues
     */
    private function sendTemplate(string $phone, array $settings, string $templateName, array $components, array $sensitiveValues, bool $requireMessageId = false): void
    {
        $baseUrl = rtrim($settings['provider_api_base_url'] ?? 'https://graph.facebook.com', '/');
        $isAlots = in_array(strtolower((string) parse_url($baseUrl, PHP_URL_HOST)), ['alots.io', 'www.alots.io'], true);

        $response = Http::withToken($settings['access_token'])->acceptJson()->connectTimeout(3)->timeout(10)
            ->post($baseUrl.'/'.config('services.whatsapp.graph_version', 'v21.0').'/'.$settings['phone_number_id'].'/messages', [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => ltrim($phone, '+'),
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => $settings['template_language']],
                    'components' => $components,
                ],
                'biz_opaque_callback_data' => (string) Str::uuid(),
            ]);

        if ($response->failed()) {
            $providerMessage = $response->json('error.message')
                ?? $response->json('error.error_user_msg')
                ?? $response->json('message');
            $detail = is_string($providerMessage)
                ? trim(str_replace(array_merge([$settings['access_token'], $phone, ltrim($phone, '+')], $sensitiveValues), '[redacted]', mb_substr($providerMessage, 0, 300)))
                : '';

            throw new RuntimeException('WhatsApp provider returned HTTP '.$response->status().($detail !== '' ? ': '.$detail : '.'));
        }

        if (($requireMessageId || ! $isAlots) && blank($response->json('messages.0.id'))) {
            throw new RuntimeException('WhatsApp provider returned HTTP '.$response->status().' without a message ID. The test was not confirmed by the provider. Check the API URL, image, and approved template.');
        }
    }
}
