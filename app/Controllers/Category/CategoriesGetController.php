<?php

namespace App\Controllers\Category;

use App\Dto\Request\PaginationRequest;
use App\Dto\Request\Category\CategoryFilterRequest;
use App\Services\Category\CategoriesSearcherService;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\ResponseInterface;

final class CategoriesGetController extends ResourceController
{
   private CategoriesSearcherService $categoriesSearcherService;
    public function __construct(){
        $this->categoriesSearcherService = new CategoriesSearcherService();
    } 

    public function search(): ResponseInterface{
        $request = $this->getRequest();

        $responses = $this->categoriesSearcherService->searchResponses($request);

        return $this->response->setJSON($responses);
    }

    private function getRequest(): CategoryFilterRequest
    {
        $request = $this->request->getJSON();

        return new CategoryFilterRequest(
            new PaginationRequest(
                $request->page ?? 1,
                $request->size ?? 100,
            ),
            $request->name ?? null
        );
    }
}
