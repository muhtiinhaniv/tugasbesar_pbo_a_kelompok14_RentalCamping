<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Kondisi alat saat dikembalikan.
 * Perilaku: menghitung denda kerusakan dan menentukan apakah alat boleh masuk stok lagi.
 */
enum EquipmentCondition: string
{
    case GOOD = 'good';
    case MINOR_DAMAGE = 'minor_damage';
    case MAJOR_DAMAGE = 'major_damage';
    case LOST = 'lost';

    /** Denda dinyatakan sebagai kelipatan harga sewa harian per unit. */
    public function feeMultiplier(): float
    {
        return match ($this) {
            self::GOOD => 0.0,
            self::MINOR_DAMAGE => 1.0,
            self::MAJOR_DAMAGE => 3.0,
            self::LOST => 10.0,
        };
    }

    public function damageFee(float $dailyPrice, int $quantity): float
    {
        return $dailyPrice * $quantity * $this->feeMultiplier();
    }

    /** Hanya alat yang baik atau rusak ringan yang kembali ke stok. */
    public function isRestockable(): bool
    {
        return match ($this) {
            self::GOOD, self::MINOR_DAMAGE => true,
            self::MAJOR_DAMAGE, self::LOST => false,
        };
    }
}
