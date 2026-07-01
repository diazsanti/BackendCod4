<?php

namespace App\Exception\Product;

use Exception;

class ProductNotFoundException extends Exception {
    public function __construct($id) {
        parent::__construct("No se encontro el producto con id: $id", 404);
    }
}