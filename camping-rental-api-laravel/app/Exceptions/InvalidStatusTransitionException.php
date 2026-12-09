<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\RentalStatus;

final class InvalidStatusTransitionException extends RentalDomainException
{
    public function __construct(
        public readonly RentalStatus $from,
        public readonly RentalStatus $to,
    ) {
        parent::__construct(
            "Status penyewaan tidak boleh berubah dari '{$from->value}' ke '{$to->value}'."
        );
    }

    public function httpStatus(): int
    {
        return 422;
    }

    public function context(): array
    {
        return [
            'from' => $this->from->value,
            'to' => $this->to->value,
            'allowed' => array_map(fn (RentalStatus $s) => $s->value, $this->from->allowedTransitions()),
        ];
    }
}
