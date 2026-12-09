<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Domain\Equipment\CookingSet;
use App\Domain\Equipment\Equipment;
use App\Domain\Equipment\EquipmentFactory;
use App\Domain\Equipment\SleepingBag;
use App\Domain\Equipment\Tent;
use App\Exceptions\EquipmentNotAvailableException;
use PHPUnit\Framework\TestCase;

class EquipmentTest extends TestCase
{
    public function test_subclasses_inherit_from_equipment_and_expose_own_specs(): void
    {
        $tent = new Tent(1, 'Dome 2P', 45000, 5, 2);
        $bag = new SleepingBag(2, 'Polar', 25000, 5, 5);
        $set = new CookingSet(3, 'Nesting', 18000, 5, 'gas');

        foreach ([$tent, $bag, $set] as $item) {
            $this->assertInstanceOf(Equipment::class, $item);
        }
        $this->assertSame(['capacity' => 2], $tent->specs());
        $this->assertSame('sleeping_bag', $bag->category());
        $this->assertSame(['fuel_type' => 'gas'], $set->specs());
    }

    public function test_reserve_reduces_stock_and_release_restores_it(): void
    {
        $tent = new Tent(1, 'Dome 2P', 45000, 5, 2);

        $tent->reserve(3);
        $this->assertSame(2, $tent->stock());

        $tent->release(3);
        $this->assertSame(5, $tent->stock());
    }

    public function test_reserve_more_than_stock_throws_exception_carrying_data(): void
    {
        $tent = new Tent(7, 'Dome 2P', 45000, 2, 2);

        try {
            $tent->reserve(5);
            $this->fail('Exception seharusnya dilempar.');
        } catch (EquipmentNotAvailableException $e) {
            $this->assertSame(7, $e->equipmentId);
            $this->assertSame(5, $e->requested);
            $this->assertSame(2, $e->available);
            $this->assertSame(409, $e->httpStatus());
        }
    }

    public function test_factory_builds_correct_subclass_and_rejects_unknown_category(): void
    {
        $this->assertInstanceOf(Tent::class, EquipmentFactory::make('tent', null, 'A', 1000, 1));

        $this->expectException(\InvalidArgumentException::class);
        EquipmentFactory::make('kapal', null, 'A', 1000, 1);
    }
}
