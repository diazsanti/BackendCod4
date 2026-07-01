<?php

namespace App\Services\Category;

use App\Converter\Category\CategoryToCategoryResponseConverter;
use App\Dto\Request\Category\CategoryRequest;
use App\Dto\Response\Category\CategoryResponse;
use App\Models\CategoryModel;

final class CategoryUpdaterService {
    private CategoryModel $categoryModel;
    private CategoryFinderService $categoryFinderService;
    private CategoryToCategoryResponseConverter $converter;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
        $this->categoryFinderService = new CategoryFinderService();
        $this->converter = new CategoryToCategoryResponseConverter();
    }

    public function update(CategoryRequest $request, int $id): CategoryResponse
    {
        $category = $this->categoryFinderService->find($id);
        $category->update($request);
        $category = $this->categoryModel->update($category);
        $response = $this->converter->convert($category);
        return $response;
    } 
}