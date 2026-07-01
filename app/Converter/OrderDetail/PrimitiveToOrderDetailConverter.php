<?php

namespace App\Converter\OrderDetail;

use App\Entity\OrderDetail\OrderDetail;

final class PrimitiveToOrderDetailConverter {
    public function convert(object $primitive): OrderDetail
    {
        return new OrderDetail(
            (int) $primitive->id,
            isset($primitive->order_id) ? (int) $primitive->order_id : null,
            (int) $primitive->product_id,
            (int) $primitive->quantity,
            (float) $primitive->price
        );
    }
}