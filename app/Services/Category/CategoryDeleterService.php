<?php

namespace App\Services\Category;

use App\Models\CategoryModel;

final class CategoryDeleterService {
    private CategoryModel $categoryModel;
    private CategoryFinderService $categoryFinderService;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
        $this->categoryFinderService = new CategoryFinderService();

    }

    public function delete(int $id): void{
        $category = $this->categoryFinderService->find($id);

        $this->categoryModel->delete($category->getId());
    }
}