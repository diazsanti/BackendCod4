<?php

namespace App\Controllers\Order;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Services\Order\OrderUpdaterStatusService;
use App\Converter\Order\OrderToPrimitiveConverter; 
use CodeIgniter\API\ResponseTrait;

class OrderAdminController extends BaseController
{
    use ResponseTrait;

    private OrderModel $orderModel;
    private OrderUpdaterStatusService $orderUpdaterStatusService;
    private OrderToPrimitiveConverter $toPrimitiveConverter;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderUpdaterStatusService = new OrderUpdaterStatusService();
        $this->toPrimitiveConverter = new OrderToPrimitiveConverter();
    }


    public function index()
    {
        try {
            $ordersEntities = $this->orderModel->findAll();
            $ordersData = [];

            foreach ($ordersEntities as $order) {
                $ordersData[] = $this->toPrimitiveConverter->convert($order);
            }

            return $this->respond([
                'status' => 200,
                'orders' => $ordersData
            ], 200);

        } catch (\Exception $e) {
            log_message('error', '[OrderAdminController::index] Error: ' . $e->getMessage());
            return $this->failServerError('Error al procesar el listado de pedidos.');
        }
    }

    public function updateStatus()
    {
        $json = $this->request->getJSON();

        if (empty($json) || !isset($json->order_id) || !isset($json->status)) {
            return $this->failValidationErrors('Faltan datos obligatorios (order_id y status).');
        }

        try {
            $this->orderUpdaterStatusService->execute((int)$json->order_id, $json->status);

            return $this->respond([
                'status' => 200,
                'message' => 'El estado del pedido ha sido actualizado de forma exitosa.'
            ], 200);

        } catch (\InvalidArgumentException $e) {
            return $this->failValidationErrors($e->getMessage());
        } catch (\Exception $e) {
            log_message('error', '[OrderAdminController::updateStatus] Error: ' . $e->getMessage());
            return $this->failServerError($e->getMessage());
        }
    }
}