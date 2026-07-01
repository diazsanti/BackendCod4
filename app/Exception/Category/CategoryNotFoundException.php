<?php

namespace App\Exception\Category;

use Exception;

class CategoryNotFoundException extends Exception {
    public function __construct(int $id) {
        parent::__construct("No se encontro la categoria con id: $id", 404);
    }
}