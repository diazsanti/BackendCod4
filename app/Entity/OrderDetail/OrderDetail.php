<?php

namespace App\Entity\OrderDetail;

final class OrderDetail {
    public function __construct(
        private ?int $id,
        private ?int $orderId, 
        private int $productId,
        private int $quantity,
        private float $price
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): float
    {
        return $this->price;
    }


    public function setOrderId(int $orderId): void
    {
        $this->orderId = $orderId;
    }

    public function getSubtotal(): float
    {
        return $this->price * $this->quantity;
    }
}