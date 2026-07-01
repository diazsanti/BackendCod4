<?php

namespace App\Controllers\Category;

use App\Dto\Request\Category\CategoryRequest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Services\Category\CategoryCreatorService;

class CategoryPostController extends ResourceController {
    private CategoryCreatorService $categoryCreatorService;

    public function __construct(){
        $this->categoryCreatorService = new CategoryCreatorService();
    }

    public function create(): ResponseInterface
    {
        $categoryRequest = $this->getRequest();
        $categoryResponse = $this->categoryCreatorService->create($categoryRequest);
        return $this->response->setJSON($categoryResponse);
    }

    private function getRequest(): CategoryRequest
    {
        $parameters = $this->request->getJSON();

        return new CategoryRequest(
            $parameters->name
        );
    }
}