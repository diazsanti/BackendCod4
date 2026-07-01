<?php 

namespace App\Controllers\User;

use App\Dto\Request\PaginationRequest;
use App\Dto\Request\User\UserFilterRequest;
use App\Services\User\Projection\UserProjectionsSearcherService;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\ResponseInterface;

final class UsersGetController extends ResourceController {
    private UserProjectionsSearcherService $userProjectionsSearcherService;

    public function __construct() {
        $this->userProjectionsSearcherService = new UserProjectionsSearcherService();
    }

    public function search(): ResponseInterface 
    {
        $request = $this->getRequest();

        $responses = $this->userProjectionsSearcherService->search($request);
        
        return $this->response->setJSON($responses);
    }

    private function getRequest(): UserFilterRequest
    {
        $request = $this->request->getJSON();

        return new UserFilterRequest(
            new PaginationRequest(
                $request->page ?? 1,
                $request->size ?? 1000,
            ),
            $request->email ?? null
        );
    }
}