<?php

namespace App\Services\Category;

use App\Converter\Category\CategoryToCategoryResponseConverter;
use App\Dto\Response\Category\CategoryResponse;
use App\Entity\Category\Category;
use App\Models\CategoryModel;
use App\Exception\Category\CategoryNotFoundException;

final class CategoryFinderService {
    private CategoryModel $categoryModel;
    private CategoryToCategoryResponseConverter $converter;

    public function __construct(){
        $this->categoryModel = new CategoryModel();
        $this->converter = new CategoryToCategoryResponseConverter();
    }

    public function find(int $id): Category
    {
        $category = $this->categoryModel->find($id);

        if (empty($category)) {
            throw new CategoryNotFoundException($id);
        }
        
        return $category;
    }
    public function findResponse (int $id): CategoryResponse{
        $category = $this->find($id);
        $response = $this->converter->convert($category);

        return $response;
    }
}