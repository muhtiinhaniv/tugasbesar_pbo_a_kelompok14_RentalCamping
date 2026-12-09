<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Customer;
use App\Domain\Equipment\Equipment;
use App\Domain\Rental;
use App\Enums\EquipmentCondition;
use App\Enums\RentalStatus;
use App\Exceptions\EntityNotFoundException;
use App\Exceptions\EquipmentNotAvailableException;
use App\Exceptions\RentalLimitExceededException;
use App\Pricing\PricingFactory;
use App\Repositories\CustomerRepositoryInterface;
use App\Repositories\EquipmentRepositoryInterface;
use App\Repositories\RentalRepositoryInterface;
use DateTimeImmutable;

/** Logika bisnis penyewaan. Semua dependensi masuk lewat constructor (DI). */
final class RentalService
{
    public const MAX_UNITS_PER_RENTAL = 10;

    public function __construct(
        private EquipmentRepositoryInterface $equipments,
        private CustomerRepositoryInterface $customers,
        private RentalRepositoryInterface $rentals,
    ) {
    }

    /**
     * @param list<array{equipment_id:int, quantity:int}> $lines
     */
    public function create(int $customerId, array $lines, DateTimeImmutable $start, DateTimeImmutable $end): Rental
    {
        $this->findCustomer($customerId);

        // Gabungkan baris dengan alat yang sama agar pengecekan stok akurat.
        $quantities = [];
        foreach ($lines as $line) {
            $id = (int) $line['equipment_id'];
            $quantities[$id] = ($quantities[$id] ?? 0) + (int) $line['quantity'];
        }

        $totalUnits = array_sum($quantities);
        if ($totalUnits > self::MAX_UNITS_PER_RENTAL) {
            throw new RentalLimitExceededException(self::MAX_UNITS_PER_RENTAL, $totalUnits);
        }

        $rental = new Rental(null, $customerId, $start, $end, PricingFactory::forDays($this->daysBetween($start, $end)));

        // Tahap 1: pastikan semua alat ada dan stoknya cukup, belum mengubah apa pun.
        $equipments = [];
        foreach ($quantities as $id => $quantity) {
            $equipment = $this->findEquipment($id);
            if (! $equipment->isAvailableFor($quantity)) {
                throw new EquipmentNotAvailableException($id, $equipment->name(), $quantity, $equipment->stock());
            }
            $equipments[$id] = $equipment;
        }

        // Tahap 2: kurangi stok dan bentuk item penyewaan.
        foreach ($quantities as $id => $quantity) {
            $equipments[$id]->reserve($quantity);
            $rental->addItem($equipments[$id], $quantity);
            $this->equipments->save($equipments[$id]);
        }

        return $this->rentals->save($rental);
    }

    public function pickUp(int $rentalId): Rental
    {
        $rental = $this->findRental($rentalId);
        $rental->transitionTo(RentalStatus::ACTIVE);

        return $this->rentals->save($rental);
    }

    /**
     * @param array<int, EquipmentCondition> $conditions equipment_id => kondisi saat kembali (default GOOD)
     */
    public function returnRental(int $rentalId, array $conditions, DateTimeImmutable $returnedAt): Rental
    {
        $rental = $this->findRental($rentalId);

        $damageFee = 0.0;
        $restock = [];
        foreach ($rental->items() as $item) {
            $condition = $conditions[$item->equipmentId()] ?? EquipmentCondition::GOOD;
            $damageFee += $condition->damageFee($item->dailyPrice(), $item->quantity());
            if ($condition->isRestockable()) {
                $restock[$item->equipmentId()] = $item->quantity();
            }
        }

        $rental->complete($returnedAt, $damageFee); // melempar exception bila status tidak valid

        foreach ($restock as $equipmentId => $quantity) {
            $equipment = $this->findEquipment($equipmentId);
            $equipment->release($quantity);
            $this->equipments->save($equipment);
        }

        return $this->rentals->save($rental);
    }

    public function cancel(int $rentalId): Rental
    {
        $rental = $this->findRental($rentalId);
        $rental->transitionTo(RentalStatus::CANCELLED);

        foreach ($rental->items() as $item) {
            $equipment = $this->findEquipment($item->equipmentId());
            $equipment->release($item->quantity());
            $this->equipments->save($equipment);
        }

        return $this->rentals->save($rental);
    }

    public function getRental(int $rentalId): Rental
    {
        return $this->findRental($rentalId);
    }

    /** @return list<Rental> */
    public function listRentals(?int $customerId = null): array
    {
        if ($customerId !== null) {
            $this->findCustomer($customerId);

            return $this->rentals->findByCustomer($customerId);
        }

        return $this->rentals->all();
    }

    private function daysBetween(DateTimeImmutable $start, DateTimeImmutable $end): int
    {
        return (int) $start->setTime(0, 0)->diff($end->setTime(0, 0))->days;
    }

    private function findCustomer(int $id): Customer
    {
        return $this->customers->find($id) ?? throw new EntityNotFoundException('Pelanggan', $id);
    }

    private function findEquipment(int $id): Equipment
    {
        return $this->equipments->find($id) ?? throw new EntityNotFoundException('Alat', $id);
    }

    private function findRental(int $id): Rental
    {
        return $this->rentals->find($id) ?? throw new EntityNotFoundException('Penyewaan', $id);
    }
}
