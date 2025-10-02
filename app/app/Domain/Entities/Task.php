<?php

namespace App\Domain\Entities;

class Task
{
    private ?int $id;
    private string $title;
    private ?string $description;
    private bool $isCompleted;

    private function __construct(
        ?int $id,
        string $title,
        ?string $description,
        bool $isCompleted
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->isCompleted = $isCompleted;
    }

    public static function create(
        ?int $id,
        string $title,
        ?string $description,
        bool $isCompleted
    ): self {
        return new self($id, $title, $description, $isCompleted);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function isCompleted(): bool
    {
        return $this->isCompleted();
    }

    public function markAsCompleted(): void
    {
        $this->isCompleted = true;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
