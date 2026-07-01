<?php

namespace App\Services\User\Projection;

use App\Models\UserModel;
use App\Converter\User\Projection\UserProjectionToUserProjectionResponseConverter;
use App\Dto\Request\User\UserFilterRequest;

final class UserProjectionsSearcherService {
    private UserModel $userModel;
    private UserProjectionToUserProjectionResponseConverter $converter;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->converter = new UserProjectionToUserProjectionResponseConverter();
    }

    public function search (UserFilterRequest $request): array
    {
        $users = $this->userModel->searchProjections($request);
        $responses = [];

        foreach ($users as $user) {
            $responses[] = $this->converter->convert($user);
        }

        return $responses;
    }
}