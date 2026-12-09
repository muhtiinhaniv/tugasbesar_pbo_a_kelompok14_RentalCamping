<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Domain\Equipment\Equipment;

interface EquipmentRepositoryInterface
{
    public function find(int $id): ?Equipment;

    /** @return list<Equipment> */
    public function all(): array;

    public function save(Equipment $equipment): Equipment;
}
