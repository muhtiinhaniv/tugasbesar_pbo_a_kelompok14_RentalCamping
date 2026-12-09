<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Domain\Rental;

interface RentalRepositoryInterface
{
    public function find(int $id): ?Rental;

    /** @return list<Rental> */
    public function all(): array;

    /** @return list<Rental> */
    public function findByCustomer(int $customerId): array;

    public function save(Rental $rental): Rental;
}
