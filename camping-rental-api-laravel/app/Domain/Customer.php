<?php

declare(strict_types=1);

namespace App\Domain;

final class Customer
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $phone,
        private string $email,
    ) {
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function assignId(int $id): void
    {
        $this->id = $id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function phone(): string
    {
        return $this->phone;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'phone' => $this->phone, 'email' => $this->email];
    }
}
