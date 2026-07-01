<?php 

namespace App\Models;

use App\Converter\CartDetail\PrimitiveToCartDetailConverter; // Asumiendo este converter
use App\Converter\CartDetail\Projection\PrimitiveToCartDetailProjectionConverter; // Para la proyección
use App\Entity\CartDetail\CartDetail;
use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class CartDetailModel {

    private BaseConnection $database;
    private PrimitiveToCartDetailConverter $converter;
    private PrimitiveToCartDetailProjectionConverter $projectionConverter;

    public function __construct() {
        $this->database = Database::connect();
        $this->converter = new PrimitiveToCartDetailConverter();
        $this->projectionConverter = new PrimitiveToCartDetailProjectionConverter();
    }

    public function insert(CartDetail $detail): CartDetail
    {
        $query = "INSERT INTO cart_details (cart_id, product_id, quantity) VALUES (?, ?, ?) ";

        $this->database->query($query, [
            $detail->getCartId(),
            $detail->getProductId(),
            $detail->getQuantity()
        ]);

        $id = $this->database->insertID();

        return new CartDetail(
            $id,
            $detail->getCartId(),
            $detail->getProductId(),
            $detail->getQuantity()
        );
    }

    public function update(CartDetail $detail): CartDetail
    {
        $query = "UPDATE cart_details SET cart_id = ?, product_id = ?, quantity = ? WHERE id = ? ";

        $this->database->query($query, [
            $detail->getCartId(),
            $detail->getProductId(),
            $detail->getQuantity(),
            $detail->getId()
        ]);

        return $detail;
    }

    public function find(int $id): ?CartDetail
    {
        $query = "SELECT CD.id, CD.cart_id, CD.product_id, CD.quantity FROM cart_details CD WHERE CD.id = ? ";
        $result = $this->database->query($query, [$id]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        return $this->converter->convert($primitive);
    }

    public function findSpecificItem(int $cartId, int $productId): ?CartDetail
    {
        $query = "SELECT CD.id, CD.cart_id, CD.product_id, CD.quantity FROM cart_details CD WHERE CD.cart_id = ? AND CD.product_id = ? ";
        $result = $this->database->query($query, [$cartId, $productId]);

        $primitive = $result->getRow();

        if (empty($primitive)) {
            return null;
        }

        return $this->converter->convert($primitive);
    }

    /**
     * Retorna las proyecciones detalladas del carrito mediante un JOIN
     * Ideal para renderizar las tablas o vistas del carrito en React.
     */
public function findCartItemProjections(int $cartId): array
    {
        // 🎯 Agregamos P.stock al SELECT
        $query = "SELECT CD.id, CD.cart_id, CD.product_id, CD.quantity, P.name as product_name, P.price as product_price, P.stock ";
        $query.= "FROM cart_details CD ";
        $query.= "INNER JOIN products P ON (CD.product_id = P.id) ";
        $query.= "WHERE CD.cart_id = ? ORDER BY CD.id ASC";

        $result = $this->database->query($query, [$cartId]);
        $primitives = $result->getResult();

        $projections = [];
        foreach ($primitives as $primitive) {
            $projections[] = $this->projectionConverter->convert($primitive);
        }

        return $projections;
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM cart_details WHERE id = ?";
        $this->database->query($query, [$id]);
    }

    public function deleteByCartId(int $cartId): void
    {
        $query = "DELETE FROM cart_details WHERE cart_id = ?";
        $this->database->query($query, [$cartId]);
    }
}