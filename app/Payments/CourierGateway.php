<?php

namespace App\Payments;

use App\Models\Order;
use App\Models\Shipment;

interface CourierGateway
{
    public function isConfigured(): bool;

    /** @return array{partner: string, tracking_number?: string, tracking_url?: string, status: string, awb?: string, provider_shipment_id?: string, label_url?: string} */
    public function book(Order $order): array;

    public function cancel(Shipment $shipment): void;

    /** @return array{status: string, tracking_number?: string, tracking_url?: string, awb?: string, label_url?: string} */
    public function sync(Shipment $shipment): array;
}
