<?php

declare(strict_types=1);

namespace App\Domain;

use App\Contracts\PricingStrategy;
use App\Domain\Equipment\Equipment;
use App\Enums\RentalStatus;
use App\Exceptions\InvalidRentalPeriodException;
use App\Exceptions\InvalidStatusTransitionException;
use DateTimeImmutable;

/**
 * Aggregate penyewaan. Membuat dan memiliki RentalItem (composition):
 * item tidak punya arti di luar Rental.
 */
final class Rental
{
    public const LATE_FEE_RATE = 0.5; // 50% dari tarif harian per hari terlambat

    /** @var list<RentalItem> */
    private array $items = [];
    private float $damageFee = 0.0;
    private float $lateFee = 0.0;
    private ?DateTimeImmutable $returnedAt = null;

    public function __construct(
        private ?int $id,
        private int $customerId,
        private DateTimeImmutable $startDate,
        private DateTimeImmutable $endDate,
        private PricingStrategy $pricing,
        private RentalStatus $status = RentalStatus::PENDING,
    ) {
        if ($endDate <= $startDate) {
            throw new InvalidRentalPeriodException($startDate, $endDate);
        }
    }

    public function addItem(Equipment $equipment, int $quantity): RentalItem
    {
        $item = new RentalItem((int) $equipment->id(), $equipment->name(), $quantity, $equipment->dailyPrice());
        $this->items[] = $item;

        return $item;
    }

    /** Dipakai repository saat membangun ulang Rental dari penyimpanan. */
    public function restoreItem(RentalItem $item): void
    {
        $this->items[] = $item;
    }

    public function restoreReturnInfo(?DateTimeImmutable $returnedAt, float $damageFee, float $lateFee): void
    {
        $this->returnedAt = $returnedAt;
        $this->damageFee = $damageFee;
        $this->lateFee = $lateFee;
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function assignId(int $id): void
    {
        $this->id = $id;
    }

    public function customerId(): int
    {
        return $this->customerId;
    }

    public function status(): RentalStatus
    {
        return $this->status;
    }

    public function startDate(): DateTimeImmutable
    {
        return $this->startDate;
    }

    public function endDate(): DateTimeImmutable
    {
        return $this->endDate;
    }

    public function pricing(): PricingStrategy
    {
        return $this->pricing;
    }

    /** @return list<RentalItem> */
    public function items(): array
    {
        return $this->items;
    }

    public function returnedAt(): ?DateTimeImmutable
    {
        return $this->returnedAt;
    }

    public function damageFee(): float
    {
        return $this->damageFee;
    }

    public function lateFee(): float
    {
        return $this->lateFee;
    }

    public function days(): int
    {
        return (int) $this->startDate->setTime(0, 0)->diff($this->endDate->setTime(0, 0))->days;
    }

    public function totalUnits(): int
    {
        return array_sum(array_map(fn (RentalItem $i) => $i->quantity(), $this->items));
    }

    public function subtotal(): float
    {
        $dailyRate = array_sum(array_map(fn (RentalItem $i) => $i->dailyRate(), $this->items));

        return $this->pricing->calculate($dailyRate, $this->days());
    }

    public function grandTotal(): float
    {
        return $this->subtotal() + $this->damageFee + $this->lateFee;
    }

    public function transitionTo(RentalStatus $target): void
    {
        if (! $this->status->canTransitionTo($target)) {
            throw new InvalidStatusTransitionException($this->status, $target);
        }
        $this->status = $target;
    }

    public function lateDays(DateTimeImmutable $returnedAt): int
    {
        $due = $this->endDate->setTime(0, 0);
        $actual = $returnedAt->setTime(0, 0);

        return $actual > $due ? (int) $due->diff($actual)->days : 0;
    }

    public function complete(DateTimeImmutable $returnedAt, float $damageFee): void
    {
        $this->transitionTo(RentalStatus::RETURNED);
        $dailyRate = array_sum(array_map(fn (RentalItem $i) => $i->dailyRate(), $this->items));
        $this->returnedAt = $returnedAt;
        $this->damageFee = $damageFee;
        $this->lateFee = $dailyRate * self::LATE_FEE_RATE * $this->lateDays($returnedAt);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'start_date' => $this->startDate->format('Y-m-d'),
            'end_date' => $this->endDate->format('Y-m-d'),
            'days' => $this->days(),
            'pricing' => $this->pricing->name(),
            'items' => array_map(fn (RentalItem $i) => $i->toArray(), $this->items),
            'subtotal' => $this->subtotal(),
            'damage_fee' => $this->damageFee,
            'late_fee' => $this->lateFee,
            'grand_total' => $this->grandTotal(),
            'returned_at' => $this->returnedAt?->format('Y-m-d'),
        ];
    }
}
