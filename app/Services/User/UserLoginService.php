<?php 

namespace App\Services\User;

use App\Dto\Request\User\UserLoginRequest;
use App\Dto\Response\User\UserLoginResponse;
use App\Exception\User\UserWrongPasswordException;
use App\Models\UserModel;

final class UserLoginService {
    
    private UserModel $userModel;
    private UserFinderByEmailService $userFinderByEmailService;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->userFinderByEmailService = new UserFinderByEmailService();
    }

    public function login(UserLoginRequest $request): UserLoginResponse
    {
        $user = $this->userFinderByEmailService->find($request->getEmail());

        if (!$user->verifyPassword($request->getPassword())) {
            throw new UserWrongPasswordException();
        }

        $user->generateToken();

        $this->userModel->update($user);

        $profileName = $this->userModel->getProfileNameById($user->getProfileId());

        return new UserLoginResponse($user->getToken(), $profileName, $user->getId());
    }

    
}