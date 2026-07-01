<?php

namespace App\Services\Product;

use App\Models\ProductModel;

final class ProductDeleterService {
    private ProductModel $productModel;
    private ProductFinderService $productFinderService;

    public function __construct(){
        $this->productModel = new ProductModel();
        $this->productFinderService = new ProductFinderService();
    }

    public function delete(int $id): void
    {
        $product = $this->productFinderService->find($id);

        $this->productModel->delete($product->getId());
    }
}