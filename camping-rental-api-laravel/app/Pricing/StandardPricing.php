<?php

declare(strict_types=1);

namespace App\Pricing;

use App\Contracts\PricingStrategy;

final class StandardPricing implements PricingStrategy
{
    public function name(): string
    {
        return 'standard';
    }

    public function calculate(float $dailyRate, int $days): float
    {
        return $dailyRate * $days;
    }
}
