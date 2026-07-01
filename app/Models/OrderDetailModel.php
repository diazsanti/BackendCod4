<?php 

namespace App\Models;

use App\Converter\OrderDetail\PrimitiveToOrderDetailConverter;
use App\Entity\OrderDetail\OrderDetail;
use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class OrderDetailModel {

    private BaseConnection $database;
    private PrimitiveToOrderDetailConverter $converter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToOrderDetailConverter();
    }

    public function insert(OrderDetail $detail): OrderDetail
    {
        $query = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?) ";

        $this->database->query($query, [
            $detail->getOrderId(),
            $detail->getProductId(),
            $detail->getQuantity(),
            $detail->getPrice()
        ]);

        $id = $this->database->insertID();

        return new OrderDetail(
            $id,
            $detail->getOrderId(),
            $detail->getProductId(),
            $detail->getQuantity(),
            $detail->getPrice()
        );
    }

    public function findByOrderId(int $orderId): array
    {
        $query = "SELECT OD.id, OD.order_id, OD.product_id, OD.quantity, OD.price FROM order_details OD WHERE OD.order_id = ? ORDER BY OD.id ASC";
        $result = $this->database->query($query, [$orderId]);

        $primitives = $result->getResult();
        $details = [];

        foreach ($primitives as $primitive) {
            $details[] = $this->converter->convert($primitive);
        }

        return $details;
    }

    public function findWithProductDataByOrderId(int $orderId): array
{
    $query = "SELECT 
                OD.id, 
                OD.order_id, 
                OD.product_id, 
                OD.quantity, 
                OD.price,
                P.name AS product_name,
                P.image_url AS product_image
              FROM order_details OD 
              INNER JOIN products P ON OD.product_id = P.id
              WHERE OD.order_id = ? 
              ORDER BY OD.id ASC";
              
    $result = $this->database->query($query, [$orderId]);
    
    return $result->getResult(); 
}

    
}