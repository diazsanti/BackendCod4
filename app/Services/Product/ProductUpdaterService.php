<?php

namespace App\Services\Product;

use App\Converter\Product\ProductToProductResponseConverter;
use App\Dto\Request\Product\ProductRequest;
use App\Dto\Response\Product\ProductResponse;
use App\Models\ProductModel;

final class ProductUpdaterService {
    private ProductModel $productModel;
    private ProductFinderService $productFinderService;
    private ProductToProductResponseConverter $converter;
    public function __construct() {
        $this->productModel = new ProductModel();
        $this->productFinderService = new ProductFinderService();
        $this->converter = new ProductToProductResponseConverter();
    }

    public function update(ProductRequest $request, int $id): ProductResponse
    {
        $product = $this->productFinderService->find($id);

        $product->update($request);

        $product = $this->productModel->update($product);

        $response = $this->converter->convert($product);
        return $response;
    }


}