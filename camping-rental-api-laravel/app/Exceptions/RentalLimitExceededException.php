<?php

declare(strict_types=1);

namespace App\Exceptions;

final class RentalLimitExceededException extends RentalDomainException
{
    public function __construct(
        public readonly int $limit,
        public readonly int $requested,
    ) {
        parent::__construct(
            "Jumlah unit melebihi batas per penyewaan: maksimal {$limit}, diminta {$requested}."
        );
    }

    public function httpStatus(): int
    {
        return 422;
    }

    public function context(): array
    {
        return ['limit' => $this->limit, 'requested' => $this->requested];
    }
}
