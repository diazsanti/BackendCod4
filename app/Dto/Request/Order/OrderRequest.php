<?php

namespace App\Dto\Request\Order;

final class OrderRequest {
    /**
     * @param OrderItemRequest[] $items
     */
    public function __construct(
        private int $userId,
        private array $items
    ) {}

    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * @return OrderItemRequest[]
     */
    public function getItems(): array
    {
        return $this->items;
    }

    /**
     * Factory method para instanciar el DTO de forma limpia desde el JSON crudo del controlador
     * de manera similar a como extraés los datos en tus controladores de usuarios.
     */
    public static function fromJson(object $json): self
    {
        $items = [];
        if (isset($json->items) && is_array($json->items)) {
            foreach ($json->items as $item) {
                $items[] = new OrderItemRequest(
                    (int) $item->productId,
                    (int) $item->quantity
                );
            }
        }

        return new self(
            (int) $json->userId,
            $items
        );
    }
}