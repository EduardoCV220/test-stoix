<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidEmailException;

class Email
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty($value) || $value === null) {
            throw new InvalidEmailException("Email cannot be empty.");
        }

        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException("Invalid email: {$value}");
        }

        $this->value = strtolower($value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
