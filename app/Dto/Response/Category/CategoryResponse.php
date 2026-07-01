<?php

namespace App\Dto\Response\Category;

final readonly class CategoryResponse {
    public function __construct(
        public int $id,
        public string $name
    ) {}
}