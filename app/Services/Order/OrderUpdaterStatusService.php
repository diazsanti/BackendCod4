<?php

namespace App\Services\Order;

use App\Models\OrderModel;
use App\Entity\Order\Order;

final class OrderUpdaterStatusService
{
    private OrderModel $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function execute(int $orderId, string $newStatus): void
    {
        $allowedStatuses = ['pending', 'shipped', 'completed', 'cancelled'];
        if (!in_array($newStatus, $allowedStatuses)) {
            throw new \InvalidArgumentException("El estado '$newStatus' no es válido.");
        }

        $order = $this->orderModel->find($orderId);
        if ($order === null) {
            throw new \Exception("No se encontró el pedido #{$orderId}.");
        }

        $order->changeStatus($newStatus);

        $this->orderModel->update($order);
    }
}