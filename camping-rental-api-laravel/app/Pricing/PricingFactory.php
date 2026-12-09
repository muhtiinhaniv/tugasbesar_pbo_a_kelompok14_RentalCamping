<?php

declare(strict_types=1);

namespace App\Pricing;

use App\Contracts\PricingStrategy;
use InvalidArgumentException;

final class PricingFactory
{
    public static function forDays(int $days): PricingStrategy
    {
        return $days >= WeeklyDiscountPricing::MIN_DAYS
            ? new WeeklyDiscountPricing()
            : new StandardPricing();
    }

    public static function fromName(string $name): PricingStrategy
    {
        return match ($name) {
            'standard' => new StandardPricing(),
            'weekly_discount' => new WeeklyDiscountPricing(),
            default => throw new InvalidArgumentException("Strategi harga tidak dikenal: {$name}"),
        };
    }
}
