<?php

namespace App\Converter\Order;

use App\Entity\Order\Order;

final class OrderToPrimitiveConverter
{

    public function convert(Order $order): array
    {
        return [
            'id'           => $order->getId(),
            'user_id'      => $order->getUserId(),
            'total_amount' => $order->getTotalAmount(),
            'status'       => $order->getStatus(),
            'created_at'   => $order->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at'   => $order->getUpdatedAt()->format('Y-m-d H:i:s'),
        ];
    }
}