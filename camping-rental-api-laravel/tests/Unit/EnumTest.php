<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\EquipmentCondition;
use App\Enums\RentalStatus;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_rental_status_allows_valid_transitions(): void
    {
        $this->assertTrue(RentalStatus::PENDING->canTransitionTo(RentalStatus::ACTIVE));
        $this->assertTrue(RentalStatus::ACTIVE->canTransitionTo(RentalStatus::RETURNED));
    }

    public function test_rental_status_rejects_invalid_transitions(): void
    {
        $this->assertFalse(RentalStatus::PENDING->canTransitionTo(RentalStatus::RETURNED));
        $this->assertFalse(RentalStatus::RETURNED->canTransitionTo(RentalStatus::ACTIVE));
        $this->assertTrue(RentalStatus::CANCELLED->isFinal());
    }

    public function test_equipment_condition_calculates_damage_fee(): void
    {
        $this->assertSame(0.0, EquipmentCondition::GOOD->damageFee(50000, 2));
        $this->assertSame(100000.0, EquipmentCondition::MINOR_DAMAGE->damageFee(50000, 2));
        $this->assertSame(500000.0, EquipmentCondition::LOST->damageFee(50000, 1));
    }

    public function test_only_good_and_minor_damage_are_restockable(): void
    {
        $this->assertTrue(EquipmentCondition::GOOD->isRestockable());
        $this->assertTrue(EquipmentCondition::MINOR_DAMAGE->isRestockable());
        $this->assertFalse(EquipmentCondition::MAJOR_DAMAGE->isRestockable());
        $this->assertFalse(EquipmentCondition::LOST->isRestockable());
    }
}
