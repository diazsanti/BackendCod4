<?php

namespace App\Entity\CartDetail\Projection;

final class CartItemProjection {
    public function __construct(
        private int $id,
        private int $cartId,
        private int $productId,
        private int $quantity,
        private string $productName,
        private float $productPrice,
        private int $productStock // 🎯 Agregamos el límite físico del stock
    ) {}

    // Getters públicos para que CodeIgniter pueda serializarlos a JSON en el controlador
    public function getId(): int { return $this->id; }
    public function getCartId(): int { return $this->cartId; }
    public function getProductId(): int { return $this->productId; }
    public function getQuantity(): int { return $this->quantity; }
    public function getProductName(): string { return $this->productName; }
    public function getProductPrice(): float { return $this->productPrice; }
    
    // 🎯 Getter para que el JSON exponga 'productStock'
    public function getProductStock(): int { return $this->productStock; } 
    
    // Método utilitario para calcular el subtotal directamente en el objeto
    public function getSubtotal(): float {
        return $this->productPrice * $this->quantity;
    }
}