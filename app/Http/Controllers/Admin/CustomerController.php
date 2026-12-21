<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function show(string $customerId): View
    {
        abort_unless(in_array($customerId, ['73423', '73424', '73425', '73426', '73427', '73428', '73429', '73430', '73431', '73432'], true), 404);

        return view('admin.customers.show', compact('customerId'));
    }
}
