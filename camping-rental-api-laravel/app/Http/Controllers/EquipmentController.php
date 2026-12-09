<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Equipment\Equipment;
use App\Domain\Equipment\EquipmentFactory;
use App\Exceptions\EntityNotFoundException;
use App\Repositories\EquipmentRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class EquipmentController extends ApiController
{
    public function __construct(private EquipmentRepositoryInterface $equipments)
    {
    }

    public function index(): JsonResponse
    {
        return $this->respond(fn () => array_map(fn (Equipment $e) => $e->toArray(), $this->equipments->all()));
    }

    public function show(int $id): JsonResponse
    {
        return $this->respond(function () use ($id) {
            $equipment = $this->equipments->find($id) ?? throw new EntityNotFoundException('Alat', $id);

            return $equipment->toArray();
        });
    }

    public function store(Request $request): JsonResponse
    {
        return $this->respond(function () use ($request) {
            $v = $request->validate([
                'category' => ['required', 'in:'.implode(',', EquipmentFactory::CATEGORIES)],
                'name' => ['required', 'string', 'max:100'],
                'daily_price' => ['required', 'numeric', 'gt:0'],
                'stock' => ['required', 'integer', 'min:0'],
                'specs' => ['sometimes', 'array'],
            ]);

            $equipment = EquipmentFactory::make(
                $v['category'], null, $v['name'], (float) $v['daily_price'], (int) $v['stock'], $v['specs'] ?? []
            );

            return $this->equipments->save($equipment)->toArray();
        }, 201);
    }
}
