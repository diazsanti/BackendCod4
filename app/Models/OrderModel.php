<?php 

namespace App\Models;

use App\Converter\Order\PrimitiveToOrderConverter;
use App\Entity\Order\Order;
use Config\Database;
use CodeIgniter\Database\BaseConnection;
use DateTime;

final class OrderModel {

    private BaseConnection $database;
    private PrimitiveToOrderConverter $converter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToOrderConverter();
    }

    public function insert(Order $order): Order
    {
        $query = "INSERT INTO orders (user_id, total_amount, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?) ";

        $now = new DateTime();
        $dateNow = $now->format("Y-m-d H:i:s");

        $this->database->query($query, [
            $order->getUserId(),
            $order->getTotalAmount(),
            $order->getStatus(),
            $dateNow,
            $dateNow
        ]);

        $id = $this->database->insertID();

        return new Order(
            $id,
            $order->getUserId(),
            $order->getTotalAmount(),
            $order->getStatus(),
            $now,
            $now,
            $order->getDetails()
        );
    }

    public function update(Order $order): Order
    {
        $query = "UPDATE orders SET user_id = ?, total_amount = ?, status = ?, updated_at = ? WHERE id = ? ";

        $now = new DateTime();
        $dateNow = $now->format("Y-m-d H:i:s");

        $this->database->query($query, [
            $order->getUserId(),
            $order->getTotalAmount(),
            $order->getStatus(),
            $dateNow,
            $order->getId()
        ]);

        return $order;
    }

    public function find(int $id): ?Order
    {
        $query = "SELECT O.id, O.user_id, O.total_amount, O.status, O.created_at, O.updated_at FROM orders O WHERE O.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        return $this->converter->convert($primitive);
    }

    public function findByUserId(int $userId): array
    {
        $query = "SELECT O.id, O.user_id, O.total_amount, O.status, O.created_at, O.updated_at FROM orders O WHERE O.user_id = ? ORDER BY O.id DESC";
        $result = $this->database->query($query, [$userId]);

        $primitives = $result->getResult();
        $orders = [];

        foreach ($primitives as $primitive) {
            $orders[] = $this->converter->convert($primitive);
        }

        return $orders;
    }

    /**
     * Recupera todos los pedidos del sistema ordenados por fecha descendente.
     * @return array Array de entidades Order.
     */
    public function findAll(): array
    {
        $query = "SELECT O.id, O.user_id, O.total_amount, O.status, O.created_at, O.updated_at FROM orders O ORDER BY O.created_at DESC";
        $result = $this->database->query($query);

        $primitives = $result->getResult();
        $orders = [];

        foreach ($primitives as $primitive) {
            $orders[] = $this->converter->convert($primitive);
        }

        return $orders;
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM orders WHERE id = ?";
        $this->database->query($query, [$id]);
    }
}