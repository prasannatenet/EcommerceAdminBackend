<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AbandonedCartController extends Controller
{
    public function show(string $cartId): View
    {
        abort_unless($cartId === '73423', 404);

        return view('admin.orders.abandon-cart-show', compact('cartId'));
    }
}
