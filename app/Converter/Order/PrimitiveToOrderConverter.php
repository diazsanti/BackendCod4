<?php

namespace App\Converter\Order;

use App\Entity\Order\Order;
use DateTime;

final class PrimitiveToOrderConverter {
    public function convert(object $primitive, array $details = []): Order
    {
        $createdAt = isset($primitive->created_at) 
            ? DateTime::createFromFormat("Y-m-d H:i:s", $primitive->created_at) ?: null 
            : null;

        $updatedAt = isset($primitive->updated_at) 
            ? DateTime::createFromFormat("Y-m-d H:i:s", $primitive->updated_at) ?: null 
            : null;

        return new Order(
            (int) $primitive->id,
            (int) $primitive->user_id,
            (float) $primitive->total_amount,
            (string) $primitive->status,
            $createdAt,
            $updatedAt,
            $details
        );
    }
}