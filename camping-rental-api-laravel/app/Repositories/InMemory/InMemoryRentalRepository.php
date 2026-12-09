<?php

declare(strict_types=1);

namespace App\Repositories\InMemory;

use App\Domain\Rental;
use App\Repositories\RentalRepositoryInterface;

final class InMemoryRentalRepository implements RentalRepositoryInterface
{
    /** @var array<int, Rental> */
    private array $data = [];
    private int $nextId = 1;

    public function find(int $id): ?Rental
    {
        return $this->data[$id] ?? null;
    }

    public function all(): array
    {
        return array_values($this->data);
    }

    public function findByCustomer(int $customerId): array
    {
        return array_values(array_filter($this->data, fn (Rental $r) => $r->customerId() === $customerId));
    }

    public function save(Rental $rental): Rental
    {
        if ($rental->id() === null) {
            $rental->assignId($this->nextId++);
        }
        $this->data[$rental->id()] = $rental;

        return $rental;
    }
}
