<?php

namespace App\Domain\Entities;

use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\ValueObjects\Name;

class User
{
    private ?int $id;
    private Name $name;
    private Email $email;
    private ?Password $password;
    private ?string $hashedPassword;

    private function __construct(
        Name $name,
        Email $email,
        ?Password $password = null,
        ?string $hashedPassword = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->hashedPassword = $hashedPassword;
    }

    public static function create(
        Name $name,
        Email $email,
        ?Password $password = null,
        ?string $hashedPassword = null,
        ?int $id = null
    ): self {
        return new self($name, $email, $password, $hashedPassword, $id);
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function id(): int
    {
        return $this->id;
    }
    public function name(): Name
    {
        return $this->name;
    }
    public function email(): Email
    {
        return $this->email;
    }
    public function password(): Password
    {
        return $this->password;
    }

    public function hashedPassword(): ?string
    {
        return $this->hashedPassword;
    }

    public function setName(Name $name): void
    {
        $this->name = $name;
    }
    public function setEmail(Email $email): void
    {
        $this->email = $email;
    }
    public function setPassword(Password $password): void
    {
        $this->password = $password;
    }
}
