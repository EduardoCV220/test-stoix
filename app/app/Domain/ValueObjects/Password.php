<?php

namespace App\Domain\ValueObjects;

use App\Domain\Exceptions\InvalidPasswordException;

class Password
{
    private string $value;

    public function __construct(string $value, bool $is_hashed = false)
    {


        if (!$is_hashed) {
            if (!$this->is_valid($value)) {
                throw new InvalidPasswordException();
            }

            $this->value = $value;
        } else {
            $this->value = $value;
        }
    }

    public function value(): string
    {
        return $this->value;
    }

    private function is_valid($value): bool
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/', $value);
    }
}
