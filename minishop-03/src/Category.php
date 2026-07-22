<?php

declare(strict_types=1);

class Category
{
    public function __construct(
        public int $id,
        public string $name,
        public string $description = ''
    ) {
    }

    // "[id] name"
    public function label(): string
    {
        return "[{$this->id}] {$this->name}";
    }
}
