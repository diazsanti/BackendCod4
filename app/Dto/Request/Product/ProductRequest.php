<?php

namespace App\Dto\Request\Product;

final readonly class    ProductRequest {
    public function __construct(
        private string $name,
        private ?string $description,
        private string $price,
        private int $stock,
        private ?string $image_url,      
        private string $category_id
    ){}
    public function getName(): string {
        return $this->name;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function getPrice(): string {
        return $this->price;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function getImageUrl(): ?string {
        return $this->image_url;
    }

    public function getCategoryId(): string {
        return $this->category_id;
    }

    
}