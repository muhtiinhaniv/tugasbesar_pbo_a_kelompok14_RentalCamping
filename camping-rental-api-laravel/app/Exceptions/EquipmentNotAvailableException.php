<?php

declare(strict_types=1);

namespace App\Exceptions;

final class EquipmentNotAvailableException extends RentalDomainException
{
    public function __construct(
        public readonly int $equipmentId,
        public readonly string $equipmentName,
        public readonly int $requested,
        public readonly int $available,
    ) {
        parent::__construct(
            "Stok {$equipmentName} tidak cukup: diminta {$requested}, tersedia {$available}."
        );
    }

    public function httpStatus(): int
    {
        return 409;
    }

    public function context(): array
    {
        return [
            'equipment_id' => $this->equipmentId,
            'equipment_name' => $this->equipmentName,
            'requested' => $this->requested,
            'available' => $this->available,
        ];
    }
}
