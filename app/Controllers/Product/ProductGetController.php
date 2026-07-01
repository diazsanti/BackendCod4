<?php

namespace App\Controllers\Product;

use App\Services\Product\Projection\ProductProjectionFinderService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductGetController extends ResourceController {
    private ProductProjectionFinderService $productFinderService;

    public function __construct() {
        $this->productFinderService = new ProductProjectionFinderService();
    }

    public function find(int $id): ResponseInterface
    {
        $product = $this->productFinderService->findResponse($id);
        return $this->response->setJSON($product);
    }
}