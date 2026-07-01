<?php

namespace App\Dto\Request\Category;

use App\Dto\Request\PaginationRequest;

final readonly class CategoryFilterRequest {
    public function __construct(
        private PaginationRequest $pagination,
        private ?string $name
    ){}

    public function getPagination(): PaginationRequest
    {
        return $this->pagination;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
}