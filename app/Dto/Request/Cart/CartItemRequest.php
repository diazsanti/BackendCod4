<?php

namespace App\Dto\Request\Cart;

final readonly class CartItemRequest {
    public function __construct(
        private int $userId,
        private int $productId,
        private int $quantity
    ) {}

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}