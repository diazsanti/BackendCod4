<?php

namespace App\Converter\Product\Projection;

use App\Entity\Product\Projection\ProductProjection;

final class PrimitiveToProductProjectionConverter {
    public function convert(object $primitive): ProductProjection {
        return new ProductProjection(
            $primitive->id ?? null,
            $primitive->name,
            $primitive->description ?? null,
            $primitive->price,
            $primitive->stock,
            $primitive->image_url ?? null,
            $primitive->category_id,
            $primitive->categoryName,
            isset($primitive->active) ? (bool) $primitive->active : true
        );  
    }
}