<?php

declare(strict_types=1);

namespace App\Repositories\Database;

use App\Domain\Rental;
use App\Domain\RentalItem;
use App\Enums\RentalStatus;
use App\Pricing\PricingFactory;
use App\Repositories\RentalRepositoryInterface;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

final class DatabaseRentalRepository implements RentalRepositoryInterface
{
    public function find(int $id): ?Rental
    {
        $row = DB::table('rentals')->where('id', $id)->first();

        return $row ? $this->hydrate($row) : null;
    }

    public function all(): array
    {
        return DB::table('rentals')->orderBy('id')->get()
            ->map(fn ($row) => $this->hydrate($row))->all();
    }

    public function findByCustomer(int $customerId): array
    {
        return DB::table('rentals')->where('customer_id', $customerId)->orderBy('id')->get()
            ->map(fn ($row) => $this->hydrate($row))->all();
    }

    public function save(Rental $rental): Rental
    {
        DB::transaction(function () use ($rental) {
            $data = [
                'customer_id' => $rental->customerId(),
                'start_date' => $rental->startDate()->format('Y-m-d'),
                'end_date' => $rental->endDate()->format('Y-m-d'),
                'pricing' => $rental->pricing()->name(),
                'status' => $rental->status()->value,
                'damage_fee' => $rental->damageFee(),
                'late_fee' => $rental->lateFee(),
                'returned_at' => $rental->returnedAt()?->format('Y-m-d'),
                'updated_at' => now(),
            ];

            if ($rental->id() === null) {
                $rental->assignId((int) DB::table('rentals')->insertGetId($data + ['created_at' => now()]));
            } else {
                DB::table('rentals')->where('id', $rental->id())->update($data);
                DB::table('rental_items')->where('rental_id', $rental->id())->delete();
            }

            foreach ($rental->items() as $item) {
                DB::table('rental_items')->insert([
                    'rental_id' => $rental->id(),
                    'equipment_id' => $item->equipmentId(),
                    'equipment_name' => $item->equipmentName(),
                    'quantity' => $item->quantity(),
                    'daily_price' => $item->dailyPrice(),
                ]);
            }
        });

        return $rental;
    }

    private function hydrate(object $row): Rental
    {
        $rental = new Rental(
            (int) $row->id,
            (int) $row->customer_id,
            new DateTimeImmutable($row->start_date),
            new DateTimeImmutable($row->end_date),
            PricingFactory::fromName($row->pricing),
            RentalStatus::from($row->status),
        );

        $items = DB::table('rental_items')->where('rental_id', $row->id)->orderBy('id')->get();
        foreach ($items as $i) {
            $rental->restoreItem(new RentalItem(
                (int) $i->equipment_id, $i->equipment_name, (int) $i->quantity, (float) $i->daily_price
            ));
        }

        $rental->restoreReturnInfo(
            $row->returned_at ? new DateTimeImmutable($row->returned_at) : null,
            (float) $row->damage_fee,
            (float) $row->late_fee,
        );

        return $rental;
    }
}
