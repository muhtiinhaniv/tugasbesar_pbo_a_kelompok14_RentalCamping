<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\CustomerRepositoryInterface;
use App\Repositories\Database\DatabaseCustomerRepository;
use App\Repositories\Database\DatabaseEquipmentRepository;
use App\Repositories\Database\DatabaseRentalRepository;
use App\Repositories\EquipmentRepositoryInterface;
use App\Repositories\RentalRepositoryInterface;
use Illuminate\Support\ServiceProvider;

/** Menghubungkan interface repository dengan implementasi database. */
final class RentalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(EquipmentRepositoryInterface::class, DatabaseEquipmentRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, DatabaseCustomerRepository::class);
        $this->app->bind(RentalRepositoryInterface::class, DatabaseRentalRepository::class);
    }
}
