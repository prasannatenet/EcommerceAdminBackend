<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $fillable = ['scope', 'key', 'value'];

    /** @return array<string, string|null> */
    public static function whatsAppSettings(): array
    {
        return self::query()->where('scope', 'whatsapp')->get()->mapWithKeys(function (self $setting): array {
            if ($setting->key === 'access_token') {
                $setting->mergeCasts(['value' => 'encrypted']);
            }

            return [$setting->key => $setting->value];
        })->all();
    }

    /** @return array<string, string|null> */
    public static function mailSettings(): array
    {
        $settings = self::query()->where('scope', 'email')->get()->keyBy('key');
        $values = [];

        foreach ($settings as $key => $setting) {
            if ($key === 'smtp_password') {
                $setting->mergeCasts(['value' => 'encrypted']);
            }

            $values[$key] = $setting->value;
        }

        return $values;
    }

    public static function applyMailConfig(): void
    {
        $settings = self::mailSettings();

        if (blank($settings['smtp_host'] ?? null)) {
            return;
        }

        $encryption = $settings['smtp_encryption'] ?? 'starttls';

        config()->set([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.url' => null,
            'mail.mailers.smtp.host' => $settings['smtp_host'],
            'mail.mailers.smtp.port' => (int) ($settings['smtp_port'] ?? 587),
            'mail.mailers.smtp.username' => $settings['smtp_username'] ?? null,
            'mail.mailers.smtp.password' => $settings['smtp_password'] ?? null,
            'mail.mailers.smtp.scheme' => match ($encryption) {
                'ssl' => 'smtps',
                'starttls' => 'smtp',
                default => null,
            },
            'mail.mailers.smtp.auto_tls' => true,
            'mail.mailers.smtp.require_tls' => $encryption === 'starttls',
            'mail.from.address' => $settings['smtp_from_email'] ?? config('mail.from.address'),
            'mail.from.name' => $settings['smtp_from_name'] ?? config('mail.from.name'),
        ]);

        app('mail.manager')->purge('smtp');
    }
}
