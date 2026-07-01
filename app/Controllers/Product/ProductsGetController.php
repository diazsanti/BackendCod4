<?php

namespace App\Controllers\Product;

use App\Dto\Request\PaginationRequest;
use App\Dto\Request\Product\ProductFilterRequest;
use App\Dto\Response\Product\ProductResponse;
use App\Services\Product\Projection\ProductsProjectionSearcherService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

final class ProductsGetController extends ResourceController {
    private ProductsProjectionSearcherService $productsSearcherService;

    public function __construct() {
        $this->productsSearcherService = new ProductsProjectionSearcherService();
    }

    public function search(): ResponseInterface
    {
        $request = $this->getRequest();
        $responses = $this->productsSearcherService->search($request);
        return $this->response->setJSON($responses);
    }

    private function getRequest(): ProductFilterRequest
    {
        $page = $this->request->getGet('page');
        $size = $this->request->getGet('size');
        $name = $this->request->getGet('name');
        $categoryId = $this->request->getGet('category_id'); 
        $includeInactive = $this->request->getGet('include_inactive') === 'true';


        return new ProductFilterRequest(
            new PaginationRequest(
                !empty($page) ? (int)$page : 1,
                $size !== null ? (int)$size : 0, 
            ),
            !empty($name) ? $name : null,
            !empty($categoryId) ? (int)$categoryId : null,
            $includeInactive 
        );
    }
}