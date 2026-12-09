<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Customer;
use App\Domain\Rental;
use App\Exceptions\EntityNotFoundException;
use App\Repositories\CustomerRepositoryInterface;
use App\Services\RentalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class CustomerController extends ApiController
{
    public function __construct(
        private CustomerRepositoryInterface $customers,
        private RentalService $service,
    ) {
    }

    public function index(): JsonResponse
    {
        return $this->respond(fn () => array_map(fn (Customer $c) => $c->toArray(), $this->customers->all()));
    }

    public function show(int $id): JsonResponse
    {
        return $this->respond(function () use ($id) {
            return ($this->customers->find($id) ?? throw new EntityNotFoundException('Pelanggan', $id))->toArray();
        });
    }

    public function store(Request $request): JsonResponse
    {
        return $this->respond(function () use ($request) {
            $v = $request->validate([
                'name' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'string', 'max:20'],
                'email' => ['required', 'email', 'max:100'],
            ]);

            return $this->customers->save(new Customer(null, $v['name'], $v['phone'], $v['email']))->toArray();
        }, 201);
    }

    public function rentals(int $id): JsonResponse
    {
        return $this->respond(fn () => array_map(
            fn (Rental $r) => $r->toArray(),
            $this->service->listRentals($id)
        ));
    }
}
