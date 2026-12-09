<?php

declare(strict_types=1);

namespace App\Repositories\Database;

use App\Domain\Equipment\Equipment;
use App\Domain\Equipment\EquipmentFactory;
use App\Repositories\EquipmentRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class DatabaseEquipmentRepository implements EquipmentRepositoryInterface
{
    public function find(int $id): ?Equipment
    {
        $row = DB::table('equipment')->where('id', $id)->first();

        return $row ? $this->hydrate($row) : null;
    }

    public function all(): array
    {
        return DB::table('equipment')->orderBy('id')->get()
            ->map(fn ($row) => $this->hydrate($row))->all();
    }

    public function save(Equipment $equipment): Equipment
    {
        $data = [
            'category' => $equipment->category(),
            'name' => $equipment->name(),
            'daily_price' => $equipment->dailyPrice(),
            'stock' => $equipment->stock(),
            'specs' => json_encode($equipment->specs()),
            'updated_at' => now(),
        ];

        if ($equipment->id() === null) {
            $equipment->assignId((int) DB::table('equipment')->insertGetId($data + ['created_at' => now()]));
        } else {
            DB::table('equipment')->where('id', $equipment->id())->update($data);
        }

        return $equipment;
    }

    private function hydrate(object $row): Equipment
    {
        return EquipmentFactory::make(
            $row->category,
            (int) $row->id,
            $row->name,
            (float) $row->daily_price,
            (int) $row->stock,
            json_decode($row->specs ?? '[]', true) ?? [],
        );
    }
}
