<?php

namespace App\Entity\Order;

use App\Entity\OrderDetail\OrderDetail;
use DateTime;

final class Order {
    /**
     * @param OrderDetail[] $details
     */
    public function __construct(
        private ?int $id,
        private int $userId,
        private float $totalAmount,
        private string $status = 'pending',
        private ?DateTime $createdAt = null,
        private ?DateTime $updatedAt = null,
        private array $details = []
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getTotalAmount(): float
    {
        return $this->totalAmount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @return OrderDetail[]
     */
    public function getDetails(): array
    {
        return $this->details;
    }


    public function changeStatus(string $newStatus): void
    {
        $allowedStatuses = ['pending','shipped', 'completed', 'cancelled'];
        if (in_array($newStatus, $allowedStatuses, true)) {
            $this->status = $newStatus;
        }
    }
}