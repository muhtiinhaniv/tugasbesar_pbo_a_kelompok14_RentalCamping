<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Rental;
use App\Enums\EquipmentCondition;
use App\Services\RentalService;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class RentalController extends ApiController
{
    public function __construct(private RentalService $service)
    {
    }

    public function index(): JsonResponse
    {
        return $this->respond(fn () => array_map(fn (Rental $r) => $r->toArray(), $this->service->listRentals()));
    }

    public function show(int $id): JsonResponse
    {
        return $this->respond(fn () => $this->service->getRental($id)->toArray());
    }

    public function store(Request $request): JsonResponse
    {
        return $this->respond(function () use ($request) {
            $v = $request->validate([
                'customer_id' => ['required', 'integer'],
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.equipment_id' => ['required', 'integer'],
                'items.*.quantity' => ['required', 'integer', 'min:1'],
            ]);

            return $this->service->create(
                (int) $v['customer_id'],
                $v['items'],
                new DateTimeImmutable($v['start_date']),
                new DateTimeImmutable($v['end_date']),
            )->toArray();
        }, 201);
    }

    public function pickUp(int $id): JsonResponse
    {
        return $this->respond(fn () => $this->service->pickUp($id)->toArray());
    }

    public function return(Request $request, int $id): JsonResponse
    {
        return $this->respond(function () use ($request, $id) {
            $v = $request->validate([
                'returned_at' => ['sometimes', 'date'],
                'conditions' => ['sometimes', 'array'],
                'conditions.*.equipment_id' => ['required', 'integer'],
                'conditions.*.condition' => ['required', 'in:'.implode(',', array_column(EquipmentCondition::cases(), 'value'))],
            ]);

            $conditions = [];
            foreach ($v['conditions'] ?? [] as $c) {
                $conditions[(int) $c['equipment_id']] = EquipmentCondition::from($c['condition']);
            }

            return $this->service->returnRental(
                $id,
                $conditions,
                new DateTimeImmutable($v['returned_at'] ?? 'today'),
            )->toArray();
        });
    }

    public function cancel(int $id): JsonResponse
    {
        return $this->respond(fn () => $this->service->cancel($id)->toArray());
    }
}
