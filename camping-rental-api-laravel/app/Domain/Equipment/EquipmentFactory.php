<?php

declare(strict_types=1);

namespace App\Domain\Equipment;

use InvalidArgumentException;

final class EquipmentFactory
{
    public const CATEGORIES = ['tent', 'sleeping_bag', 'cooking_set'];

    public static function make(string $category, ?int $id, string $name, float $dailyPrice, int $stock, array $specs = []): Equipment
    {
        return match ($category) {
            'tent' => new Tent($id, $name, $dailyPrice, $stock, (int) ($specs['capacity'] ?? 2)),
            'sleeping_bag' => new SleepingBag($id, $name, $dailyPrice, $stock, (int) ($specs['comfort_temp'] ?? 10)),
            'cooking_set' => new CookingSet($id, $name, $dailyPrice, $stock, (string) ($specs['fuel_type'] ?? 'gas')),
            default => throw new InvalidArgumentException("Kategori alat tidak dikenal: {$category}"),
        };
    }
}
