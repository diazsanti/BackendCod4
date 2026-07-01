<?php

namespace App\Exception\User;

use Exception;

class UserNotFoundException extends Exception {
    public function __construct($id) {
        parent::__construct("No se encontro el usuario con id: $id", 404);
    }
}