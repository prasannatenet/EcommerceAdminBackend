<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function show(string $orderId): View
    {
        abort_unless(in_array($orderId, ['73423', '73424', '73425', '73426', '73427', '73428'], true), 404);

        return view('admin.orders.show', compact('orderId'));
    }
}
