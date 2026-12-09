<?php

declare(strict_types=1);

namespace App\Pricing;

use App\Contracts\PricingStrategy;

/** Diskon 10% untuk sewa 7 hari atau lebih. */
final class WeeklyDiscountPricing implements PricingStrategy
{
    public const MIN_DAYS = 7;
    public const DISCOUNT = 0.10;

    public function name(): string
    {
        return 'weekly_discount';
    }

    public function calculate(float $dailyRate, int $days): float
    {
        $total = $dailyRate * $days;

        return $days >= self::MIN_DAYS ? $total * (1 - self::DISCOUNT) : $total;
    }
}
