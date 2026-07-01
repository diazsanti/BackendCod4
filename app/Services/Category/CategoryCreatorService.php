<?php

namespace App\Services\Category;

use App\Converter\Category\CategoryToCategoryResponseConverter;
use App\Dto\Request\Category\CategoryRequest;
use App\Dto\Response\Category\CategoryResponse;
use App\Entity\Category\Category;
use App\Models\CategoryModel;

final class CategoryCreatorService {

    private CategoryModel $categoryModel;
    private CategoryToCategoryResponseConverter $converter;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
        $this->converter = new CategoryToCategoryResponseConverter();
    }

    public function create(CategoryRequest $request): CategoryResponse
    {
        $category = Category::convertFromRequest($request);
        $newCategory = $this->categoryModel->insert($category);
        $categoryResponse = $this->converter->convert($newCategory);
        return $categoryResponse;
    }
}