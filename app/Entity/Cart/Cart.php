<?php

namespace App\Entity\Cart;

use DateTime;

final class Cart {
    public function __construct(
        private ?int $id,
        private int $userId,
        private ?DateTime $createdAt = null,
        private ?DateTime $updatedAt = null
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }
}