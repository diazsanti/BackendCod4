<?php

namespace App\Dto\Request\Product;

use App\Dto\Request\PaginationRequest;

final readonly class ProductFilterRequest {
    public function __construct(
        private PaginationRequest $pagination,
        private ?string $name,
        private ?int $categoryId = null,
        private bool $includeInactive = false
    ) {}

    public function getPagination(): PaginationRequest {
        return $this->pagination;
    }

    public function getName(): ?string {
        return $this->name;
    }

    // 📋 NUEVO: Getter para recuperar el ID en el ProductModel
    public function getCategoryId(): ?int {
        return $this->categoryId;
    }

    public function getIncludeInactive(): bool {
        return $this->includeInactive;
    }
}