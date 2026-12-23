<?php

namespace App\Support;

use Illuminate\Http\Request;

class AdminPagination
{
    public static function perPage(int $default = 10, ?Request $request = null): int
    {
        $perPage = ($request ?? request())->integer('per_page', $default);

        return in_array($perPage, [10, 12, 15, 25, 50, 100], true) ? $perPage : $default;
    }
}
