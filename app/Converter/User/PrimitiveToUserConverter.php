<?php 

namespace App\Converter\User;

use App\Entity\User\User;
use DateTime;

final class PrimitiveToUserConverter {
    public function convert(object $primitive): User
    {
        return new User(
            $primitive->id,
            $primitive->username,
            $primitive->email,
            $primitive->password,
            $primitive->dni,
            $primitive->profile_id,
            $primitive->token,
            new DateTime($primitive->token_expiration_date)
        );
    }
}