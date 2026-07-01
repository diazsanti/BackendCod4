<?php

namespace App\Dto\Response\Product\Projection;


final readonly class ProductProjectionResponse {
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public string $price,
        public int $stock,
        public ?string $image_url,      
        public string $category_id,
        public string $categoryName,
        public bool $active
        
    ) {}
}