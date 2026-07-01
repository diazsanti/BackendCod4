<?php

namespace App\Dto\Request\Category;

final readonly class CategoryRequest {
    public function __construct(
        private string $name
    ) {}

    public function getName(): string
    {
        return $this->name;
    }
}