<?php 

namespace App\Controllers\User;

use App\Services\User\Projection\UserProjectionFinderService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class UserGetController extends ResourceController {
    private UserProjectionFinderService $userProjectionFinderService;

    public function __construct() {
        $this->userProjectionFinderService = new UserProjectionFinderService();
    }

    public function find(int $id): ResponseInterface 
    {
        $user = $this->userProjectionFinderService->findResponse($id);
        return $this->response->setJSON($user);
    }
}