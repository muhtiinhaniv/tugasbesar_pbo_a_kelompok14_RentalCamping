<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/** Induk semua exception domain penyewaan alat camping. */
abstract class RentalDomainException extends RuntimeException
{
    abstract public function httpStatus(): int;

    /** Data spesifik yang dibawa exception, ikut dikirim di respons JSON. */
    abstract public function context(): array;
}
