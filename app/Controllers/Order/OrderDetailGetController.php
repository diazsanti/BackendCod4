<?php

namespace App\Controllers\Order;

use App\Controllers\BaseController;
use App\Services\Order\OrderDetailWithProductDataService; 
use CodeIgniter\API\ResponseTrait;

class OrderDetailGetController extends BaseController
{
    use ResponseTrait;

    private OrderDetailWithProductDataService $orderDetailService;

    public function __construct()
    {
        $this->orderDetailService = new OrderDetailWithProductDataService();
    }


    public function show($orderId = null)
    {
        if (empty($orderId)) {
            return $this->failValidationErrors('El ID de la orden es obligatorio.');
        }

        try {
            $detailsData = $this->orderDetailService->execute((int)$orderId);

            return $this->respond([
                'status' => 200,
                'order_id' => (int)$orderId,
                'details' => $detailsData
            ], 200);

        } catch (\Exception $e) {
            log_message('error', '[OrderDetailGetController] Error: ' . $e->getMessage());
            return $this->failServerError('Error en el servidor al recuperar los detalles del pedido.');
        }
    }
}