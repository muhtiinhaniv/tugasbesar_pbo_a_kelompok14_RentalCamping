<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Domain\Customer;

interface CustomerRepositoryInterface
{
    public function find(int $id): ?Customer;

    /** @return list<Customer> */
    public function all(): array;

    public function save(Customer $customer): Customer;
}
