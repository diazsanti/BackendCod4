<?php

namespace App\Controllers\Category;

use App\Services\Category\CategoryFinderService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class CategoryGetController extends ResourceController {
    private CategoryFinderService $categoryFinderService;
    
    public function __construct(){
        $this->categoryFinderService = new CategoryFinderService();
    }

    public function find(int $id): ResponseInterface{
        $category = $this->categoryFinderService->findResponse($id);

        return $this->response->setJSON($category);
    }

}