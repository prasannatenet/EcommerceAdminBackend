<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Refund;

class OrderPdf
{
    public function invoice(Order $order): string
    {
        $order->loadMissing('items');
        $lines = ['INVOICE', 'Order #'.$order->id.' | '.($order->created_at?->format('d M Y') ?? ''), 'Customer: '.$order->customer_name.' | '.$order->customer_email, 'Shipping: '.implode(', ', array_filter($order->shipping_address ?? [])), str_repeat('-', 85)];
        foreach ($order->items as $item) {
            $lines[] = $item->product_name.' ('.$item->sku.') x '.$item->quantity.' @ INR '.$item->unit_price.' = INR '.$item->line_total;
        }
        array_push($lines, str_repeat('-', 85), 'Subtotal: INR '.$order->subtotal, 'Combo discount: INR '.$order->combo_discount, 'Coupon discount: INR '.$order->coupon_discount, 'Gehna Coins: INR '.$order->coins_discount, 'Shipping: INR '.$order->shipping_charge, 'TOTAL: INR '.$order->total, 'Payment: '.strtoupper($order->payment_status));
        if ($order->coupon_reward_coins > 0) {
            $lines[] = 'Coupon reward: '.$order->coupon_reward_coins.' Gehna Coins on delivery';
        }

        return $this->document($lines);
    }

    public function creditNote(Refund $refund): string
    {
        $refund->loadMissing('order');

        return $this->document(['CREDIT NOTE', 'Refund #'.$refund->id.' | Order #'.$refund->order_id, 'Customer: '.$refund->order->customer_name, 'Date: '.($refund->processed_at?->format('d M Y') ?? now()->format('d M Y')), 'Method: '.str_replace('_', ' ', strtoupper($refund->method)), 'Reason: '.$refund->reason, 'REFUND: INR '.$refund->amount, 'Status: '.strtoupper($refund->status)]);
    }

    /** @param array<int, string> $lines */
    private function document(array $lines): string
    {
        $wrapped = [];
        foreach ($lines as $line) {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $line);
            foreach (explode("\n", wordwrap($ascii === false ? '' : $ascii, 88, "\n", true)) as $part) {
                $wrapped[] = $part;
            }
        }
        $pages = array_chunk($wrapped, 46);
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'];
        $pageIds = [];
        foreach ($pages as $index => $pageLines) {
            $pageId = 4 + $index * 2;
            $streamId = $pageId + 1;
            $pageIds[] = $pageId.' 0 R';
            $commands = [];
            foreach ($pageLines as $lineIndex => $line) {
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
                $commands[] = 'BT /F1 10 Tf 48 '.(790 - $lineIndex * 16).' Td ('.$escaped.') Tj ET';
            }
            $stream = implode("\n", $commands)."\n";
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$streamId.' 0 R >>';
            $objects[$streamId] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream';
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $pageIds).'] /Count '.count($pageIds).' >>';
        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$body."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) {
            $pdf .= sprintf('%010d 00000 n ', $offsets[$id])."\n";
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
    }
}
