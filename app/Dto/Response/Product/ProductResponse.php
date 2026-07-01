<?php

namespace App\Dto\Response\Product;

use JsonSerializable;


final readonly class ProductResponse {
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public string $price,
        public int $stock,
        public ?string $image_url,      
        public string $category_id,
        public bool $active
        
    ) {}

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
            'active' => $this->active // 👈 2. AGREGAR ESTA LÍNEA PARA ENVIARLA A REACT
        ];
    }
}