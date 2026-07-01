<?php

namespace App\Controllers\Product;

use App\Dto\Request\Product\ProductRequest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Services\Product\ProductCreatorService;

class ProductPostController extends ResourceController {

    private ProductCreatorService $productCreatorService;

    public function __construct() {
        $this->productCreatorService = new ProductCreatorService();
    }

    public function create(): ResponseInterface
    {
        $productRequest = $this->getRequest();
        $productResponse = $this->productCreatorService->create($productRequest);
        return $this->response->setJSON($productResponse);
    }

    private function getRequest(): ProductRequest
    {
        $parameters = $this->request->getJSON();

        return new ProductRequest(
            $parameters->name,
            $parameters->description,
            $parameters->price,
            $parameters->stock,
            $parameters->image_url,
            $parameters->category_id
        );
    }
}

