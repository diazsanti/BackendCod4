<?php

namespace App\Controllers\Category;

use App\Dto\Request\Category\CategoryRequest;
use App\Services\Category\CategoryUpdaterService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class CategoryPutController extends ResourceController {
    private CategoryUpdaterService $categoryUpdaterService;

    public function __construct() {
        $this->categoryUpdaterService = new CategoryUpdaterService();
    }

    public function put(int $id): ResponseInterface
    {
        $request = $this->getRequest();

        $response = $this->categoryUpdaterService->update($request, $id);

        return $this->response->setJSON($response);
    }

    private function getRequest(): CategoryRequest{
        $request = $this ->request->getJSON();

        return new CategoryRequest(
            $request->name
        );
    }
}