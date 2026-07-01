<?php 

namespace App\Converter\User\Projection;

use App\Entity\User\Projection\UserProjection;
use DateTime;

final class PrimitiveToUserProjectionConverter {
    public function convert(object $primitive): UserProjection
    {
        return new UserProjection(
            $primitive->id,
            $primitive->username,
            $primitive->email,
            $primitive->dni,
            $primitive->profile_id,
            $primitive->profile_name
        );
    }
}