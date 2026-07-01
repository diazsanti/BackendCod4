<?php

namespace App\Services\Auth;

use App\Models\UserModel;
use DateTime;

final class TokenValidatorService {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function validate(string $token): bool
    {
        $cleanToken = str_replace('Bearer ', '', $token);

        $user = $this->userModel->findByToken($cleanToken);

        if (empty($user)) {
            return false;
        }

        $expirationDate = $user->getTokenExpirationDate(); 
        $now = new DateTime();

        if ($expirationDate !== null && $now > $expirationDate) {
            return false; 
        }

        return true;
    }
}