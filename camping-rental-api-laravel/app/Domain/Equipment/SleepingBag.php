<?php

declare(strict_types=1);

namespace App\Domain\Equipment;

final class SleepingBag extends Equipment
{
    public function __construct(?int $id, string $name, float $dailyPrice, int $stock, private int $comfortTemp)
    {
        parent::__construct($id, $name, $dailyPrice, $stock);
    }

    public function category(): string
    {
        return 'sleeping_bag';
    }

    public function specs(): array
    {
        return ['comfort_temp' => $this->comfortTemp];
    }
}
