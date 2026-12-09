<?php

declare(strict_types=1);

namespace App\Contracts;

/** Kontrak perhitungan harga sewa. Diimplementasikan oleh beberapa strategi harga. */
interface PricingStrategy
{
    public function name(): string;

    /** Total harga untuk tarif harian gabungan ($dailyRate) selama $days hari. */
    public function calculate(float $dailyRate, int $days): float;
}
