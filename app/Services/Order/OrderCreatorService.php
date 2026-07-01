<?php

namespace App\Services\Order;

use App\Dto\Request\Order\OrderRequest;
use App\Entity\Order\Order;
use App\Entity\OrderDetail\OrderDetail;
use App\Exception\Order\OrderResourceNotFoundException;
use App\Exception\Order\OrderInsufficientStockException;
use App\Exception\Order\InvalidOrderException;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;
use App\Models\CartModel;
use App\Models\CartDetailModel;
use App\Models\ProductModel; 
use Config\Database;
use CodeIgniter\Database\BaseConnection;

final class OrderCreatorService 
{
    private BaseConnection $database;
    private OrderModel $orderModel;
    private OrderDetailModel $orderDetailModel;
    private CartModel $cartModel;
    private CartDetailModel $cartDetailModel;
    private ProductModel $productModel; 

    public function __construct() 
    {
        $this->database         = Database::connect();
        $this->orderModel       = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
        $this->cartModel        = new CartModel();
        $this->cartDetailModel  = new CartDetailModel();
        $this->productModel     = new ProductModel(); 
    }

    /**
     * Procesa y asienta de forma transaccional la compra del e-commerce
     * 
     * @param OrderRequest $request
     * @return array Información resumida del éxito de la operación
     * 
     * @throws OrderResourceNotFoundException
     * @throws OrderInsufficientStockException
     * @throws InvalidOrderException
     */
    public function execute(OrderRequest $request): array 
    {
        if (empty($request->getItems())) {
            throw new InvalidOrderException("No se puede procesar una orden con el carrito vacío.");
        }

        $this->database->transBegin();

        try {
            $totalAmount = 0.0;
            $orderDetailsToSave = [];

            foreach ($request->getItems() as $item) {
                
                $product = $this->productModel->find($item->getProductId());
                
                if (!$product) {
                    throw new OrderResourceNotFoundException("El producto con ID {$item->getProductId()} no existe.");
                }

                $productStock = $product->getStock();
                $productName  = $product->getName();
                $productPrice = (float) $product->getPrice();

                if ($productStock < $item->getQuantity()) {
                    throw new OrderInsufficientStockException("Stock insuficiente para el producto: {$productName}. Disponibles: {$productStock}");
                }

                $totalAmount += ($productPrice * $item->getQuantity());

                $orderDetailsToSave[] = new OrderDetail(
                    null,
                    null, 
                    $item->getProductId(),
                    $item->getQuantity(),
                    $productPrice
                );

                $this->productModel->decrementStock($item->getProductId(), $item->getQuantity());
            }

            $orderEntity = new Order(
                null,
                $request->getUserId(),
                $totalAmount,
                'pending' 
            );

            $savedOrder = $this->orderModel->insert($orderEntity);
            $orderId = $savedOrder->getId();

            foreach ($orderDetailsToSave as $detailEntity) {
                $detailEntity->setOrderId($orderId);
                $this->orderDetailModel->insert($detailEntity);
            }

            $cart = $this->cartModel->findByUserId($request->getUserId());
            if ($cart) {
                $this->cartDetailModel->deleteByCartId($cart->getId());
            }

            if ($this->database->transStatus() === false) {
                $this->database->transRollback();
                throw new \RuntimeException("Error interno al confirmar la transacción de la orden.");
            }

            $this->database->transCommit();

            return [
                'success' => true,
                'orderId' => $orderId,
                'total'   => $totalAmount,
                'message' => "La orden #{$orderId} fue procesada y guardada con éxito."
            ];

        } catch (\Exception $e) {
            $this->database->transRollback();
            throw $e; 
        }
    }
}
