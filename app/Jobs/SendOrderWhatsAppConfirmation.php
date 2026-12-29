<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Setting;
use App\Services\WhatsAppOtpSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderWhatsAppConfirmation implements ShouldQueue
{
    use Queueable;

    public int $tries = 1;

    public function __construct(public int $orderId) {}

    public function handle(WhatsAppOtpSender $sender): void
    {
        $settings = Setting::whatsAppSettings();
        $image = trim((string) ($settings['order_confirmation_image'] ?? ''));
        if (($settings['enabled'] ?? '0') !== '1' || $image === '') {
            Log::warning('Order WhatsApp confirmation skipped: integration or header image is not configured.', ['order_id' => $this->orderId]);

            return;
        }

        $order = Order::query()->with('items')->findOrFail($this->orderId);
        $phone = preg_replace('/\D+/', '', $order->customer_phone);
        if (strlen($phone) === 10) {
            $phone = '91'.$phone;
        }
        if (strlen($phone) < 8 || strlen($phone) > 15) {
            Log::warning('Order WhatsApp confirmation skipped: invalid customer phone.', ['order_id' => $order->id]);

            return;
        }

        $items = $order->items->map(fn ($item): string => $item->quantity.' x '.$item->product_name)->implode(', ');
        $bodyValues = [
            $order->customer_name,
            (string) $order->id,
            mb_substr($items, 0, 900),
            'INR '.number_format((float) $order->total, 2, '.', ','),
        ];

        try {
            $sender->sendOrderConfirmationTest($phone, $image, $bodyValues);
        } catch (Throwable $exception) {
            Log::error('Order WhatsApp confirmation failed.', ['order_id' => $order->id, 'error' => $exception->getMessage()]);
            throw $exception;
        }
    }
}
