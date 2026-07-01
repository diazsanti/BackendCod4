<?php 

namespace App\Models;

use App\Converter\Cart\PrimitiveToCartConverter; // Asumiendo que crearás este converter
use App\Entity\Cart\Cart;
use Config\Database;
use CodeIgniter\Database\BaseConnection;
use DateTime;

final class CartModel {

    private BaseConnection $database;
    private PrimitiveToCartConverter $converter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToCartConverter();
    }

    public function insert(Cart $cart): Cart
    {
        $query = "INSERT INTO carts (user_id, created_at, updated_at) VALUES (?, ?, ?) ";

        $now = new DateTime();
        $dateNow = $now->format("Y-m-d H:i:s");

        $this->database->query($query, [
            $cart->getUserId(),
            $dateNow,
            $dateNow
        ]);

        $id = $this->database->insertID();

        return new Cart(
            $id,
            $cart->getUserId(),
            $now,
            $now
        );
    }

    public function update(Cart $cart): Cart
    {
        $query = "UPDATE carts SET user_id = ?, updated_at = ? WHERE id = ? ";

        $now = new DateTime();
        $dateNow = $now->format("Y-m-d H:i:s");

        $this->database->query($query, [
            $cart->getUserId(),
            $dateNow,
            $cart->getId()
        ]);

        return $cart;
    }

    public function find(int $id): ?Cart
    {
        $query = "SELECT C.id, C.user_id, C.created_at, C.updated_at FROM carts C WHERE C.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        return $this->converter->convert($primitive);
    }

    public function findByUserId(int $userId): ?Cart
    {
        $query = "SELECT C.id, C.user_id, C.created_at, C.updated_at FROM carts C WHERE C.user_id = ? ";
        $result = $this->database->query($query, [$userId]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        return $this->converter->convert($primitive);
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM carts WHERE id = ?";
        $this->database->query($query, [$id]);
    }
}