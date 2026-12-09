<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Customer;
use App\Domain\Equipment\Tent;
use App\Enums\EquipmentCondition;
use App\Enums\RentalStatus;
use App\Exceptions\EntityNotFoundException;
use App\Exceptions\EquipmentNotAvailableException;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\RentalLimitExceededException;
use App\Repositories\InMemory\InMemoryCustomerRepository;
use App\Repositories\InMemory\InMemoryEquipmentRepository;
use App\Repositories\InMemory\InMemoryRentalRepository;
use App\Services\RentalService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class RentalServiceTest extends TestCase
{
    private InMemoryEquipmentRepository $equipments;
    private RentalService $service;

    protected function setUp(): void
    {
        $this->equipments = new InMemoryEquipmentRepository();
        $customers = new InMemoryCustomerRepository();

        $this->equipments->save(new Tent(null, 'Dome 2P', 50000, 5, 2)); // id 1
        $customers->save(new Customer(null, 'Raka', '0812', 'raka@example.com')); // id 1

        $this->service = new RentalService($this->equipments, $customers, new InMemoryRentalRepository());
    }

    private function create(int $qty = 2, string $end = '2026-12-04')
    {
        return $this->service->create(
            1,
            [['equipment_id' => 1, 'quantity' => $qty]],
            new DateTimeImmutable('2026-12-01'),
            new DateTimeImmutable($end),
        );
    }

    public function test_create_rental_reserves_stock_and_starts_pending(): void
    {
        $rental = $this->create(2);

        $this->assertSame(RentalStatus::PENDING, $rental->status());
        $this->assertSame(3, $this->equipments->find(1)->stock());
        $this->assertSame(300000.0, $rental->subtotal());
    }

    public function test_create_rental_fails_when_stock_is_insufficient_and_keeps_stock(): void
    {
        try {
            $this->create(6);
            $this->fail('Exception seharusnya dilempar.');
        } catch (EquipmentNotAvailableException $e) {
            $this->assertSame(6, $e->requested);
            $this->assertSame(5, $e->available);
        }
        $this->assertSame(5, $this->equipments->find(1)->stock());
    }

    public function test_create_rental_fails_when_unit_limit_exceeded(): void
    {
        $this->expectException(RentalLimitExceededException::class);
        $this->create(RentalService::MAX_UNITS_PER_RENTAL + 1);
    }

    public function test_long_rental_uses_weekly_discount(): void
    {
        $rental = $this->create(1, '2026-12-08'); // 7 hari

        $this->assertSame('weekly_discount', $rental->pricing()->name());
        $this->assertEqualsWithDelta(315000.0, $rental->subtotal(), 0.001);
    }

    public function test_pickup_then_return_restocks_equipment(): void
    {
        $rental = $this->create(2);
        $this->service->pickUp((int) $rental->id());

        $returned = $this->service->returnRental((int) $rental->id(), [], new DateTimeImmutable('2026-12-04'));

        $this->assertSame(RentalStatus::RETURNED, $returned->status());
        $this->assertSame(5, $this->equipments->find(1)->stock());
        $this->assertSame(0.0, $returned->damageFee());
    }

    public function test_lost_equipment_is_charged_and_not_restocked(): void
    {
        $rental = $this->create(2);
        $this->service->pickUp((int) $rental->id());

        $returned = $this->service->returnRental(
            (int) $rental->id(),
            [1 => EquipmentCondition::LOST],
            new DateTimeImmutable('2026-12-04'),
        );

        $this->assertSame(1000000.0, $returned->damageFee()); // 50.000 x 2 unit x 10
        $this->assertSame(3, $this->equipments->find(1)->stock());
    }

    public function test_cancel_pending_rental_releases_stock(): void
    {
        $rental = $this->create(3);

        $cancelled = $this->service->cancel((int) $rental->id());

        $this->assertSame(RentalStatus::CANCELLED, $cancelled->status());
        $this->assertSame(5, $this->equipments->find(1)->stock());
    }

    public function test_cannot_return_rental_that_was_never_picked_up(): void
    {
        $rental = $this->create(1);

        $this->expectException(InvalidStatusTransitionException::class);
        $this->service->returnRental((int) $rental->id(), [], new DateTimeImmutable('2026-12-04'));
    }

    public function test_unknown_customer_or_rental_throws_not_found(): void
    {
        try {
            $this->service->getRental(99);
            $this->fail('Exception seharusnya dilempar.');
        } catch (EntityNotFoundException $e) {
            $this->assertSame('Penyewaan', $e->entity);
            $this->assertSame(99, $e->id);
        }

        $this->expectException(EntityNotFoundException::class);
        $this->service->create(42, [['equipment_id' => 1, 'quantity' => 1]], new DateTimeImmutable('2026-12-01'), new DateTimeImmutable('2026-12-02'));
    }
}
