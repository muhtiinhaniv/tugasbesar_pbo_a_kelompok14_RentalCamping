<?php

declare(strict_types=1);

namespace App\Domain;

/** Baris item dalam sebuah penyewaan. Hanya hidup di dalam Rental (composition). */
final class RentalItem
{
    public function __construct(
        private int $equipmentId,
        private string $equipmentName,
        private int $quantity,
        private float $dailyPrice,
    ) {
    }

    public function equipmentId(): int
    {
        return $this->equipmentId;
    }

    public function equipmentName(): string
    {
        return $this->equipmentName;
    }

    public function quantity(): int
    {
        return $this->quantity;
    }

    public function dailyPrice(): float
    {
        return $this->dailyPrice;
    }

    /** Tarif harian untuk seluruh unit item ini. */
    public function dailyRate(): float
    {
        return $this->dailyPrice * $this->quantity;
    }

    public function toArray(): array
    {
        return [
            'equipment_id' => $this->equipmentId,
            'equipment_name' => $this->equipmentName,
            'quantity' => $this->quantity,
            'daily_price' => $this->dailyPrice,
        ];
    }
}
