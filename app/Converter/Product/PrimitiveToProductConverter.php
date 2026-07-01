<?php

namespace App\Converter\Product;

use App\Entity\Product\Product;

final class PrimitiveToProductConverter {
    public function convert(object $primitive): Product {
        return new Product(
            $primitive->id ?? null,
            $primitive->name,
            $primitive->description ?? null,
            $primitive->price,
            $primitive->stock,
            $primitive->image_url ?? null,
            $primitive->category_id,
            isset($primitive->active) ? (bool) $primitive->active : true
        );  
    }
}