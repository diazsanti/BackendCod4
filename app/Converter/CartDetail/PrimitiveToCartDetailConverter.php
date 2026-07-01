<?php

namespace App\Converter\CartDetail;

use App\Entity\CartDetail\CartDetail;
use stdClass;

final class PrimitiveToCartDetailConverter {

    public function convert(stdClass $primitive): CartDetail
    {
        return new CartDetail(
            (int) $primitive->id,
            (int) $primitive->cart_id,
            (int) $primitive->product_id,
            (int) $primitive->quantity
        );
    }
}