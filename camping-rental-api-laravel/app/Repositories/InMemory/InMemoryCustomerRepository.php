<?php

declare(strict_types=1);

namespace App\Repositories\InMemory;

use App\Domain\Customer;
use App\Repositories\CustomerRepositoryInterface;

final class InMemoryCustomerRepository implements CustomerRepositoryInterface
{
    /** @var array<int, Customer> */
    private array $data = [];
    private int $nextId = 1;

    public function find(int $id): ?Customer
    {
        return $this->data[$id] ?? null;
    }

    public function all(): array
    {
        return array_values($this->data);
    }

    public function save(Customer $customer): Customer
    {
        if ($customer->id() === null) {
            $customer->assignId($this->nextId++);
        }
        $this->data[$customer->id()] = $customer;

        return $customer;
    }
}
