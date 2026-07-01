<?php

namespace App\Dto\Response\Cart;

use JsonSerializable;

final readonly class CartDetailResponse implements JsonSerializable {
    public function __construct(
        private int $id,
        private int $cartId,
        private int $productId,
        private int $quantity
    ) {}

    public function getId(): int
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
     * 🚀 Este método le dice explícitamente a PHP y a CodeIgniter
     * cómo transformar este objeto a JSON cuando se envía a Postman/React.
     */
    public function jsonSerialize(): array
    {
        return [
            'id'        => $this->id,
            'cartId'    => $this->cartId,
            'productId' => $this->productId,
            'quantity'  => $this->quantity,
        ];
    }
}