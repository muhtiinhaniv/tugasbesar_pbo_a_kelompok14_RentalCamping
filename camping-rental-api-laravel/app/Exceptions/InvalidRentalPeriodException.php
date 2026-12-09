<?php

declare(strict_types=1);

namespace App\Exceptions;

use DateTimeImmutable;

final class InvalidRentalPeriodException extends RentalDomainException
{
    public function __construct(
        public readonly DateTimeImmutable $startDate,
        public readonly DateTimeImmutable $endDate,
    ) {
        parent::__construct(
            'Tanggal selesai ('.$endDate->format('Y-m-d').') harus setelah tanggal mulai ('.$startDate->format('Y-m-d').').'
        );
    }

    public function httpStatus(): int
    {
        return 422;
    }

    public function context(): array
    {
        return [
            'start_date' => $this->startDate->format('Y-m-d'),
            'end_date' => $this->endDate->format('Y-m-d'),
        ];
    }
}
