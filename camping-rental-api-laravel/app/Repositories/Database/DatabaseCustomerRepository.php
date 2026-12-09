<?php

declare(strict_types=1);

namespace App\Repositories\Database;

use App\Domain\Customer;
use App\Repositories\CustomerRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class DatabaseCustomerRepository implements CustomerRepositoryInterface
{
    public function find(int $id): ?Customer
    {
        $row = DB::table('customers')->where('id', $id)->first();

        return $row ? $this->hydrate($row) : null;
    }

    public function all(): array
    {
        return DB::table('customers')->orderBy('id')->get()
            ->map(fn ($row) => $this->hydrate($row))->all();
    }

    public function save(Customer $customer): Customer
    {
        $data = [
            'name' => $customer->name(),
            'phone' => $customer->phone(),
            'email' => $customer->email(),
            'updated_at' => now(),
        ];

        if ($customer->id() === null) {
            $customer->assignId((int) DB::table('customers')->insertGetId($data + ['created_at' => now()]));
        } else {
            DB::table('customers')->where('id', $customer->id())->update($data);
        }

        return $customer;
    }

    private function hydrate(object $row): Customer
    {
        return new Customer((int) $row->id, $row->name, $row->phone, $row->email);
    }
}
