<?php

declare(strict_types=1);

namespace App\Domain\Equipment;

final class Tent extends Equipment
{
    public function __construct(?int $id, string $name, float $dailyPrice, int $stock, private int $capacity)
    {
        parent::__construct($id, $name, $dailyPrice, $stock);
    }

    public function category(): string
    {
        return 'tent';
    }

    public function specs(): array
    {
        return ['capacity' => $this->capacity];
    }
}
