<?php 

namespace App\Services\User\Projection;

use App\Converter\User\Projection\UserProjectionToUserProjectionResponseConverter;
use App\Dto\Response\User\Projection\UserProjectionResponse;
use App\Entity\User\Projection\UserProjection;
use App\Models\UserModel;
use App\Exception\User\UserNotFoundException;

final class UserProjectionFinderService {

    private UserModel $userModel;
    private UserProjectionToUserProjectionResponseConverter $converter;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->converter = new UserProjectionToUserProjectionResponseConverter();
    }

    public function find(int $id): UserProjection 
    {
        $user = $this->userModel->findProjection($id);

        if (empty($user)) {
            throw new UserNotFoundException($id);
        }

        return $user;
    }

    public function findResponse(int $id): UserProjectionResponse
    {
        $user = $this->find($id);
        
        $response = $this->converter->convert($user);

        return $response;
    }
}