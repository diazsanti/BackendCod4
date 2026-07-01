<?php 

namespace App\Converter\User\Projection;

use App\Dto\Response\User\Projection\UserProjectionResponse;
use App\Entity\User\Projection\UserProjection;


final class UserProjectionToUserProjectionResponseConverter {

    public function convert(UserProjection $user): UserProjectionResponse
    {
        return new UserProjectionResponse(
            $user->getId(),
            $user->getUserName(),
            $user->getEmail(),
            $user->getDni(),
            $user->getProfileId(),
            $user->getProfileName()

        );
    }
}