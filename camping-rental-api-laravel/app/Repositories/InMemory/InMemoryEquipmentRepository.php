<?php

declare(strict_types=1);

namespace App\Repositories\InMemory;

use App\Domain\Equipment\Equipment;
use App\Repositories\EquipmentRepositoryInterface;

final class InMemoryEquipmentRepository implements EquipmentRepositoryInterface
{
    /** @var array<int, Equipment> */
    private array $data = [];
    private int $nextId = 1;

    public function find(int $id): ?Equipment
    {
        return $this->data[$id] ?? null;
    }

    public function all(): array
    {
        return array_values($this->data);
    }

    public function save(Equipment $equipment): Equipment
    {
        if ($equipment->id() === null) {
            $equipment->assignId($this->nextId++);
        }
        $this->data[$equipment->id()] = $equipment;

        return $equipment;
    }
}
