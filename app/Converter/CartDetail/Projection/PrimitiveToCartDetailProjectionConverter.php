<?php

namespace App\Converter\CartDetail\Projection;

use App\Entity\CartDetail\Projection\CartItemProjection;
use stdClass;

final class PrimitiveToCartDetailProjectionConverter {

    public function convert(stdClass $primitive): CartItemProjection
    {
        return new CartItemProjection(
            (int) $primitive->id,
            (int) $primitive->cart_id,
            (int) $primitive->product_id,
            (int) $primitive->quantity,
            $primitive->product_name,
            (float) $primitive->product_price,
            (int) $primitive->stock
        );
    }
}