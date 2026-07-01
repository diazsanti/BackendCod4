<?php

namespace App\Services\Category;

use App\Converter\Category\CategoryToCategoryResponseConverter;
use App\Dto\Request\Category\CategoryFilterRequest;
use App\Dto\Response\Category\CategoryResponse;
use App\Models\CategoryModel;

final class CategoriesSearcherService {
    private CategoryModel $categoryModel;
    private CategoryToCategoryResponseConverter $converter;

    public function __construct(){
        $this->categoryModel = new CategoryModel();
        $this->converter = new CategoryToCategoryResponseConverter();
    }

    /**
     * @return CategoryResponse[]
     */
    public function searchResponses(CategoryFilterRequest $request): array{
        $entities = $this->categoryModel->search($request);

        $responses = [];
        foreach ($entities as $entity) {
            $responses[] = $this->converter->convert($entity);
        }

        return $responses;
    }
}