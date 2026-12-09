<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Status siklus hidup sebuah penyewaan.
 * Enum ini punya perilaku: aturan transisi status yang valid.
 */
enum RentalStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case RETURNED = 'returned';
    case CANCELLED = 'cancelled';

    /** @return list<RentalStatus> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDING => [self::ACTIVE, self::CANCELLED],
            self::ACTIVE => [self::RETURNED],
            self::RETURNED, self::CANCELLED => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu pengambilan',
            self::ACTIVE => 'Sedang disewa',
            self::RETURNED => 'Sudah dikembalikan',
            self::CANCELLED => 'Dibatalkan',
        };
    }
}
