<?php

namespace App\Controllers\Order;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use CodeIgniter\API\ResponseTrait;

class OrderGetController extends BaseController
{
    use ResponseTrait;

    private OrderModel $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function listByUser($userId = null)
    {
        if (empty($userId)) {
            return $this->failValidationErrors('El ID de usuario es obligatorio.');
        }

        try {
            $orderEntities = $this->orderModel->findByUserId((int)$userId);

            $ordersData = [];
            foreach ($orderEntities as $order) {
                $ordersData[] = [
                    'id'           => $order->getId(),
                    'userId'       => $order->getUserId(),
                    'total_amount' => $order->getTotalAmount(),
                    'status'       => $order->getStatus(),
                    'created_at'   => $order->getCreatedAt()->format('Y-m-d H:i:s'),
                ];
            }

            return $this->respond([
                'status' => 200,
                'orders' => $ordersData
            ], 200);

        } catch (\Exception $e) {
            log_message('error', '[OrderGetController] Error: ' . $e->getMessage());
            return $this->failServerError('Error en el servidor al recuperar tus pedidos.');
        }
    }
}