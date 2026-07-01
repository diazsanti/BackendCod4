<?php

namespace App\Entity\Product\Projection;

use JsonSerializable; // 👈 1. IMPORTAMOS LA INTERFAZ

final class ProductProjection implements JsonSerializable { // 👈 2. IMPLEMENTAMOS LA INTERFAZ
    public function __construct(
        private int $id,
        private string $name,
        private ?string $description,
        private string $price,
        private int $stock,
        private ?string $image_url,
        private string $category_id,
        private string $categoryName,
        private bool $active // Asegurate de que el convertidor ya te lo pase acá
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): ?string { return $this->description; }
    public function getPrice(): string { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function getImageUrl(): ?string { return $this->image_url; }
    public function getCategoryId(): string { return $this->category_id; }
    public function getCategoryName(): string { return $this->categoryName; }
    public function isActive(): bool { return $this->active; }

    // 🚀 3. AGREGAMOS ESTE MÉTODO OBLIGATORIO
    // Esto le dicta a CodeIgniter exactamente qué campos meter al armar el JSON
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'image_url' => $this->image_url,
            'category_id' => $this->category_id,
            'categoryName' => $this->categoryName,
            'active' => $this->active // 👈 ¡ACÁ NACE LA MAGIA PARA REACT!
        ];
    }
}