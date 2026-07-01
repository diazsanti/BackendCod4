<?php 

namespace App\Converter\Product;

use App\Dto\Response\Product\ProductResponse;
use App\Entity\Product\Product;

final class ProductToProductResponseConverter {
    public function convert(Product $product): ProductResponse
    {
        return new ProductResponse(
            $product->getId(),
            $product->getName(),
            $product->getDescription(),
            $product->getPrice(),
            $product->getStock(),
            $product->getImageUrl(),
            $product->getCategoryId(),
            $product->isActive()
            
        );
    }
}