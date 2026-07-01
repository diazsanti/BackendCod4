<?php 

namespace App\Converter\Category;

use App\Dto\Response\Category\CategoryResponse;
use App\Entity\Category\Category;

final class CategoryToCategoryResponseConverter {
    public function convert (Category $category): CategoryResponse
    {
        return new CategoryResponse(
            $category->getId(),
            $category->getName()
        );
    }
}