<?php

namespace App\Dto\Response\Cart\Projection;

use JsonSerializable;

final readonly class CartItemProjectionResponse implements JsonSerializable {
    public function __construct(
        private int $id,
        private int $cartId,
        private int $productId,
        private int $quantity,
        private string $productName,
        private float $productPrice,
        private float $subtotal,
        private int $productStock
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'id'           => $this->id,
            'cartId'       => $this->cartId,
            'productId'    => $this->productId,
            'quantity'     => $this->quantity,
            'productName'  => $this->productName,
            'productPrice' => $this->productPrice,
            'subtotal'     => $this->subtotal,
            'productStock' =>$this->productStock
        ];
    }
}