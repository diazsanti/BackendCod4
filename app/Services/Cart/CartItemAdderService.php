<?php

namespace App\Services\Cart;

use App\Dto\Request\Cart\CartItemRequest;
use App\Dto\Response\Cart\CartDetailResponse;
use App\Entity\Cart\Cart;
use App\Entity\CartDetail\CartDetail;
use App\Models\CartModel;
use App\Models\CartDetailModel;
use App\Models\ProductModel; 
use App\Converter\CartDetail\CartDetailToCartDetailResponseConverter;
use RuntimeException; 

final class CartItemAdderService {

    private CartModel $cartModel;
    private CartDetailModel $cartDetailModel;
    private ProductModel $productModel; 
    private CartDetailToCartDetailResponseConverter $responseConverter;

    public function __construct() {
        $this->cartModel = new CartModel();
        $this->cartDetailModel = new CartDetailModel();
        $this->productModel = new ProductModel(); 
        $this->responseConverter = new CartDetailToCartDetailResponseConverter();
    }

public function add(CartItemRequest $request): CartDetailResponse
    {
        $productEntity = $this->productModel->find($request->getProductId());
        if ($productEntity === null) {
            throw new RuntimeException("El producto solicitado no existe.");
        }

        $stockDisponible = (int)$productEntity->getStock();

        $cartEntity = $this->cartModel->findByUserId($request->getUserId());

        if ($cartEntity === null) {
            $newCart = new Cart(null, $request->getUserId());
            $cartEntity = $this->cartModel->insert($newCart);
        }

        $cartDetailEntity = $this->cartDetailModel->findSpecificItem(
            $cartEntity->getId(), 
            $request->getProductId()
        );

        $cantidadPrevia = ($cartDetailEntity !== null) ? $cartDetailEntity->getQuantity() : 0;
        $cantidadNuevaTotal = $cantidadPrevia + $request->getQuantity();

        if ($cantidadNuevaTotal > $stockDisponible) {
            throw new RuntimeException("Ups! No puedes agregar más. Solo quedan {$stockDisponible} unidades disponibles de este producto y ya tienes {$cantidadPrevia} en tu carrito.");
        }

        if ($cartDetailEntity !== null) {
            $cartDetailEntity->incrementQuantity($request->getQuantity());
            $processedDetail = $this->cartDetailModel->update($cartDetailEntity);
        } else {
            $newDetail = new CartDetail(
                null,
                $cartEntity->getId(),
                $request->getProductId(),
                $request->getQuantity()
            );
            $processedDetail = $this->cartDetailModel->insert($newDetail);
        }

        return $this->responseConverter->convert($processedDetail);
    }
}