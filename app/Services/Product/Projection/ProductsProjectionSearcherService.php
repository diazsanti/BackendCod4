<?php

namespace App\Services\Product\Projection;

use App\Converter\Product\Projection\ProductProjectionToProductProjectionResponseConverter;
use App\Dto\Request\Product\ProductFilterRequest;
use App\Models\ProductModel;
use App\Dto\Response\Product\Projection\ProductProjectionResponse;

final class ProductsProjectionSearcherService {

    private ProductModel $productModel;
    private ProductProjectionToProductProjectionResponseConverter $converter;

    public function __construct(){
        $this->productModel = new ProductModel();
        $this->converter = new ProductProjectionToProductProjectionResponseConverter();
    }

    /**
     * @return ProductProjectionResponse[]
     */

    public function search(ProductFilterRequest $request): array
    {
        $entities = $this->productModel->searchProjections($request);
        $responses =[];
        foreach($entities as $entity) {
            $responses[] = $this->converter->convert($entity);
        }
        return $responses;
    }
}