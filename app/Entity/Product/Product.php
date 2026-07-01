<?php

namespace App\Entity\Product;

use App\Dto\Request\Product\ProductRequest;

final class Product {
    public function __construct(
        private ?int $id,
        private string $name,
        private ?string $description,
        private string $price,
        private int $stock,
        private ?string $image_url,      
        private string $category_id,
        private bool $active = true
        
    ) {}

    

    public function update(ProductRequest $request): void
    {
        $this->name = $request->getName();
        $this->description = $request->getDescription();
        $this->price = $request->getPrice();
        $this->stock = $request->getStock();
        $this->image_url = $request->getImageUrl();
        $this->category_id = $request->getCategoryId();
    }

    public function getId(): ?int {
        return $this->id;
    }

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

    public function isActive(): bool { 
        return $this->active; 
    }

    

    public static function convertFromRequest(ProductRequest $request): Product {
        return new Product(
            null,
            $request->getName(),
            $request->getDescription(),
            $request->getPrice(),
            $request->getStock(),
            $request->getImageUrl(),
            $request->getCategoryId(),
            true
            
        );
    }
}