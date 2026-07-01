<?php

namespace App\Services\Order;

use App\Models\OrderDetailModel;
use Config\Database;

final class OrderDetailWithProductDataService
{
    private OrderDetailModel $orderDetailModel;

    public function __construct()
    {
        $this->orderDetailModel = new OrderDetailModel();
    }

    /**
    * @param int $orderId Identificador único del pedido padre.
     * @return array Array asociativo de tipos primitivos listo para la API JSON.
     */
    public function execute(int $orderId): array
    {
        
// 1. Una sola consulta eficiente que trae todo con JOIN
    $rows = $this->orderDetailModel->findWithProductDataByOrderId($orderId);
    
    $mappedDetails = [];

    // 2. El bucle ahora solo procesa los datos en memoria, sin tocar la BD
    foreach ($rows as $row) {
        $mappedDetails[] = [
            'id'            => (int)$row->id,
            'order_id'      => (int)$row->order_id,
            'product_id'    => (int)$row->product_id,
            'product_name'  => $row->product_name ?? ('Producto #' . $row->product_id),
            'product_image' => $row->product_image, 
            'quantity'      => (int)$row->quantity,
            'price'         => (float)$row->price,
        ];
    }

    return $mappedDetails;
    }
}