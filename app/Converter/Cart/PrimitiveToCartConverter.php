<?php

namespace App\Converter\Cart;

use App\Entity\Cart\Cart;
use DateTime;
use stdClass;

final class PrimitiveToCartConverter {

    public function convert(stdClass $primitive): Cart
    {
        return new Cart(
            (int) $primitive->id,
            (int) $primitive->user_id,
            new DateTime($primitive->created_at),
            new DateTime($primitive->updated_at)
        );
    }
}