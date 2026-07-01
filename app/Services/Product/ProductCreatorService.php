<?php 

namespace App\Services\Product;

use App\Converter\Product\ProductToProductResponseConverter;
use App\Dto\Request\Product\ProductRequest;
use App\Dto\Response\Product\ProductResponse;
use App\Entity\Product\Product;
use App\Models\ProductModel;

final class ProductCreatorService {
    private ProductModel $productModel;
    private ProductToProductResponseConverter $converter;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->converter = new ProductToProductResponseConverter();
    }

    public function create(ProductRequest $request): ProductResponse
    {
        $product = Product::convertFromRequest($request);
        $newProduct = $this->productModel->insert($product);
        $productResponse = $this->converter->convert($newProduct);
        return $productResponse;
    }
}