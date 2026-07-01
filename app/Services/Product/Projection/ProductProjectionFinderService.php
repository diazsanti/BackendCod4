<?php

namespace App\Services\Product\Projection; 

use App\Converter\Product\Projection\ProductProjectionToProductProjectionResponseConverter;
use App\Dto\Response\Product\Projection\ProductProjectionResponse;
use App\Entity\Product\Projection\ProductProjection;
use App\Models\ProductModel;
Use App\Exception\Product\ProductNotFoundException;

final class ProductProjectionFinderService {
    private ProductModel $productModel;
    private ProductProjectionToProductProjectionResponseConverter $converter;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->converter = new ProductProjectionToProductProjectionResponseConverter();
    }

    public function find(int $id): ProductProjection
    {
        $product = $this->productModel->findProjection($id);

        if(empty($product)) {
            throw new ProductNotFoundException($id);
        }

        return $product;
    }

    public function findResponse(int $id): ProductProjectionResponse
    {
        $product = $this->find($id);
        $response = $this->converter->convert($product);
        return $response; 
    }
}