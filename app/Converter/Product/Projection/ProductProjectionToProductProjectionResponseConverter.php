<?php 

namespace App\Converter\Product\Projection;

use App\Dto\Response\Product\Projection\ProductProjectionResponse;
use App\Entity\Product\Projection\ProductProjection;

final class ProductProjectionToProductProjectionResponseConverter {
    public function convert(ProductProjection $product): ProductProjectionResponse
    {
        return new ProductProjectionResponse(
            $product->getId(),
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getStock(),
            $product->getImageUrl(),
            $product->getCategoryId(),
            $product->getCategoryName(),
            $product->isActive()
            
        );
    }
}