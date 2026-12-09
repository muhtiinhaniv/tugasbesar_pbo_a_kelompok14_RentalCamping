<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Equipment\Tent;
use App\Domain\Rental;
use App\Enums\RentalStatus;
use App\Exceptions\InvalidRentalPeriodException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Pricing\StandardPricing;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class RentalTest extends TestCase
{
    private function makeRental(string $start = '2026-12-01', string $end = '2026-12-04'): Rental
    {
        $rental = new Rental(null, 1, new DateTimeImmutable($start), new DateTimeImmutable($end), new StandardPricing());
        $rental->addItem(new Tent(1, 'Dome 2P', 50000, 5, 2), 2);

        return $rental;
    }

    public function test_rental_composes_items_and_calculates_subtotal(): void
    {
        $rental = $this->makeRental();

        $this->assertCount(1, $rental->items());
        $this->assertSame(3, $rental->days());
        $this->assertSame(300000.0, $rental->subtotal()); // 50.000 x 2 unit x 3 hari
    }

    public function test_invalid_status_transition_throws_exception_with_data(): void
    {
        $rental = $this->makeRental();

        try {
            $rental->transitionTo(RentalStatus::RETURNED);
            $this->fail('Exception seharusnya dilempar.');
        } catch (InvalidStatusTransitionException $e) {
            $this->assertSame(RentalStatus::PENDING, $e->from);
            $this->assertSame(RentalStatus::RETURNED, $e->to);
        }
    }

    public function test_end_date_must_be_after_start_date(): void
    {
        $this->expectException(InvalidRentalPeriodException::class);
        $this->makeRental('2026-12-05', '2026-12-05');
    }

    public function test_late_return_adds_late_fee(): void
    {
        $rental = $this->makeRental();
        $rental->transitionTo(RentalStatus::ACTIVE);

        $rental->complete(new DateTimeImmutable('2026-12-06'), 0.0); // telat 2 hari

        $this->assertSame(RentalStatus::RETURNED, $rental->status());
        $this->assertSame(100000.0, $rental->lateFee()); // 100.000 x 50% x 2 hari
        $this->assertSame(400000.0, $rental->grandTotal());
    }
}
