<?php

namespace Database\Seeders;

use App\Domain\Customer;
use App\Domain\Equipment\EquipmentFactory;
use App\Repositories\CustomerRepositoryInterface;
use App\Repositories\EquipmentRepositoryInterface;
use Illuminate\Database\Seeder;

/** Data dummy buatan sendiri. Jalankan: php artisan db:seed --class=CampingSeeder */
class CampingSeeder extends Seeder
{
    public function run(EquipmentRepositoryInterface $equipments, CustomerRepositoryInterface $customers): void
    {
        $items = [
            ['tent', 'Tenda Dome Rimba 2P', 45000, 6, ['capacity' => 2]],
            ['tent', 'Tenda Dome Rimba 4P', 70000, 4, ['capacity' => 4]],
            ['tent', 'Tenda Ultralight Puncak 1P', 55000, 3, ['capacity' => 1]],
            ['sleeping_bag', 'Sleeping Bag Dacron Hangat', 15000, 10, ['comfort_temp' => 15]],
            ['sleeping_bag', 'Sleeping Bag Polar Gunung', 25000, 6, ['comfort_temp' => 5]],
            ['cooking_set', 'Kompor Lipat + Nesting Gas', 20000, 8, ['fuel_type' => 'gas']],
            ['cooking_set', 'Nesting Alumunium Spiritus', 18000, 5, ['fuel_type' => 'spirtus']],
        ];

        foreach ($items as [$category, $name, $price, $stock, $specs]) {
            $equipments->save(EquipmentFactory::make($category, null, $name, $price, $stock, $specs));
        }

        $people = [
            ['Raka Pratama', '081234560001', 'raka@example.com'],
            ['Sinta Maharani', '081234560002', 'sinta@example.com'],
            ['Bayu Wicaksono', '081234560003', 'bayu@example.com'],
        ];

        foreach ($people as [$name, $phone, $email]) {
            $customers->save(new Customer(null, $name, $phone, $email));
        }
    }
}
