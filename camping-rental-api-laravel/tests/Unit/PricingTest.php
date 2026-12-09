<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Contracts\PricingStrategy;
use App\Pricing\PricingFactory;
use App\Pricing\StandardPricing;
use App\Pricing\WeeklyDiscountPricing;
use PHPUnit\Framework\TestCase;

class PricingTest extends TestCase
{
    public function test_standard_pricing_multiplies_rate_by_days(): void
    {
        $this->assertSame(150000.0, (new StandardPricing())->calculate(50000, 3));
    }

    public function test_weekly_pricing_gives_discount_from_seven_days(): void
    {
        $pricing = new WeeklyDiscountPricing();

        $this->assertSame(300000.0, $pricing->calculate(50000, 6));
        $this->assertEqualsWithDelta(315000.0, $pricing->calculate(50000, 7), 0.001);
    }

    public function test_factory_picks_strategy_by_duration_and_both_implement_interface(): void
    {
        $short = PricingFactory::forDays(2);
        $long = PricingFactory::forDays(8);

        $this->assertInstanceOf(PricingStrategy::class, $short);
        $this->assertInstanceOf(PricingStrategy::class, $long);
        $this->assertInstanceOf(StandardPricing::class, $short);
        $this->assertInstanceOf(WeeklyDiscountPricing::class, $long);
    }
}
