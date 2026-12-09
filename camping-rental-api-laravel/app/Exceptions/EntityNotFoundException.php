<?php

declare(strict_types=1);

namespace App\Exceptions;

final class EntityNotFoundException extends RentalDomainException
{
    public function __construct(
        public readonly string $entity,
        public readonly int $id,
    ) {
        parent::__construct("{$entity} dengan id {$id} tidak ditemukan.");
    }

    public function httpStatus(): int
    {
        return 404;
    }

    public function context(): array
    {
        return ['entity' => $this->entity, 'id' => $this->id];
    }
}
