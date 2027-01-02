<?php

namespace App\Support;

use App\Models\Setting;

class GehnaCoinConversion
{
    /** @var array<int, int> */
    public const COINS_PER_RUPEE_OPTIONS = [1, 2, 4, 5, 10, 20, 25, 50, 100];

    public static function coinsPerRupee(): int
    {
        $coinsPerRupee = (int) (Setting::query()
            ->where('scope', 'shop')
            ->where('key', 'coins_per_rupee')
            ->value('value') ?? 50);

        return in_array($coinsPerRupee, self::COINS_PER_RUPEE_OPTIONS, true) ? $coinsPerRupee : 50;
    }

    public static function paisePerCoin(): int
    {
        return intdiv(100, self::coinsPerRupee());
    }
}
