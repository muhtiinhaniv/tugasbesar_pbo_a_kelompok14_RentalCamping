<?php

declare(strict_types=1);

namespace App\Domain\Equipment;

final class CookingSet extends Equipment
{
    public function __construct(?int $id, string $name, float $dailyPrice, int $stock, private string $fuelType)
    {
        parent::__construct($id, $name, $dailyPrice, $stock);
    }

    public function category(): string
    {
        return 'cooking_set';
    }

    public function specs(): array
    {
        return ['fuel_type' => $this->fuelType];
    }
}
