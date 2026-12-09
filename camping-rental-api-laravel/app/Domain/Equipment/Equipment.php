<?php

declare(strict_types=1);

namespace App\Domain\Equipment;

use App\Exceptions\EquipmentNotAvailableException;
use InvalidArgumentException;

/** Induk hierarki alat camping (inheritance). */
abstract class Equipment
{
    public function __construct(
        private ?int $id,
        private string $name,
        private float $dailyPrice,
        private int $stock,
    ) {
        if ($dailyPrice <= 0) {
            throw new InvalidArgumentException('Harga sewa harian harus lebih dari 0.');
        }
        if ($stock < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }
    }

    abstract public function category(): string;

    /** Atribut khusus tiap jenis alat. */
    abstract public function specs(): array;

    public function id(): ?int
    {
        return $this->id;
    }

    public function assignId(int $id): void
    {
        $this->id = $id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function dailyPrice(): float
    {
        return $this->dailyPrice;
    }

    public function stock(): int
    {
        return $this->stock;
    }

    public function isAvailableFor(int $quantity): bool
    {
        return $quantity > 0 && $this->stock >= $quantity;
    }

    public function reserve(int $quantity): void
    {
        if (! $this->isAvailableFor($quantity)) {
            throw new EquipmentNotAvailableException(
                (int) $this->id, $this->name, $quantity, $this->stock
            );
        }
        $this->stock -= $quantity;
    }

    public function release(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah yang dikembalikan harus lebih dari 0.');
        }
        $this->stock += $quantity;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category(),
            'name' => $this->name,
            'daily_price' => $this->dailyPrice,
            'stock' => $this->stock,
            'specs' => $this->specs(),
        ];
    }
}
