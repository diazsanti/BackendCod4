<?php

namespace App\Services\Product; 

use App\Converter\Product\ProductToProductResponseConverter;
use App\Dto\Response\Product\ProductResponse;
use App\Entity\Product\Product;
use App\Models\ProductModel;
Use App\Exception\Product\ProductNotFoundException;

final class ProductFinderService {
    private ProductModel $productModel;
    private ProductToProductResponseConverter $converter;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->converter = new ProductToProductResponseConverter();
    }

    public function find(int $id): Product
    {
        $product = $this->productModel->find($id);

        if(empty($product)) {
            throw new ProductNotFoundException($id);
        }

        return $product;
    }

    public function findResponse(int $id): ProductResponse
    {
        $product = $this->find($id);
        $response = $this->converter->convert($product);
        return $response; 
    }
}