<?php 

namespace App\Controllers\User;

use App\Dto\Request\User\UserRequest;
use App\Services\User\UserUpdaterService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;
use DateTime;

class UserPutController extends ResourceController {
    private UserUpdaterService $userUpdaterService;
    private UserModel $userModel; 

    public function __construct() {
        $this->userUpdaterService = new UserUpdaterService();
        $this->userModel = new UserModel(); 
    }

    public function put(int $id): ResponseInterface 
    {
        $request = $this->getRequest($id); 

        $response = $this->userUpdaterService->update($request, $id);

        return $this->response->setJSON($response);
    }

    private function getRequest(int $userId): UserRequest
    {
        $parameters = $this->request->getJson();

        $currentUser = $this->userModel->find($userId); 

        $profileId = isset($parameters->profileId) ? (int)$parameters->profileId : (int)$currentUser->getProfileId();

        $dni = ($parameters->dni === null || $parameters->dni === "") ? null : (int)$parameters->dni;

        return new UserRequest(
            $parameters->username,
            $parameters->email,
            $parameters->password ?? $currentUser->getPassword(), 
            $dni,
            $profileId 
        );
    }
}