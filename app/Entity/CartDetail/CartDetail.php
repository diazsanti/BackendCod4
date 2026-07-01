<?php

namespace App\Entity\CartDetail;

final class CartDetail {
    public function __construct(
        private ?int $id,
        private int $cartId,
        private int $productId,
        private int $quantity
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCartId(): int
    {
        return $this->cartId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * Incrementa la cantidad de unidades en el renglón
     */
    public function incrementQuantity(int $amount): void
    {
        $this->quantity += $amount;
    }

    /**
     * Permite fijar una cantidad específica (útil si el usuario escribe el número en el input)
     */
    public function changeQuantity(int $newQuantity): void
    {
        if ($newQuantity <= 0) {
            $this->quantity = 1; // Salvaguarda para que nunca quede en 0 o negativo
            return;
        }
        $this->quantity = $newQuantity;
    }
}