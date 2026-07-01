<?php

namespace App\Entity\Category;

use App\Dto\Request\Category\CategoryRequest;

final class Category {
    public function __construct(
        private ?int $id,
        private string $name
    ){}

    public function update(CategoryRequest $request): void
    {
        $this->name = $request->getName();
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }

    public static function convertFromRequest (CategoryRequest $request): Category
    {
        return new Category(
            null,
            $request->getName()
        );
    }

}