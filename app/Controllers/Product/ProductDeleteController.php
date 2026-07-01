<?php

namespace App\Controllers\Product;

use App\Services\Product\ProductDeleterService;
use App\Services\Product\ProductFinderService;  
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductDeleteController extends ResourceController {
    private ProductDeleterService $productDeleterService;
    private ProductFinderService $productFinderService; 

    public function __construct() {
        $this->productDeleterService = new ProductDeleterService();
        $this->productFinderService = new ProductFinderService(); 
    }

    public function do(int $id): ResponseInterface
    {

        $product = $this->productFinderService->find($id);

        if (is_null($product)) {
            return $this->response->setJSON([
                "error" => "El producto no existe."
            ])->setStatusCode(404);
        }

        $wasActive = $product->isActive(); 

        $this->productDeleterService->delete($id);

        $message = $wasActive 
            ? "El producto ha sido dado de baja correctamente." 
            : "El producto ha sido reactivado con éxito.";

        return $this->response->setJSON([
            "success" => true,
            "message" => $message,
            "id" => $id,
            "active" => !$wasActive 
        ])->setStatusCode(200);
    }
}