<?php

namespace App\Services\Product;

use App\Converter\Product\ProductToProductResponseConverter;
use App\Dto\Request\Product\ProductFilterRequest;
use App\Dto\Response\Product\ProductResponse;
use App\Models\ProductModel;

final class ProductsSearcherService {

    private ProductModel $productModel;
    private ProductToProductResponseConverter $converter;

    public function __construct(){
        $this->productModel = new ProductModel();
        $this->converter = new ProductToProductResponseConverter();
    }

    /**
     * @return ProductResponse[]
     */

    public function searchResponses(ProductFilterRequest $request): array
    {
        $entities = $this->productModel->search($request);
        $responses =[];
        foreach($entities as $entity) {
            $responses[] = $this->converter->convert($entity);
        }
        return $responses;
    }
}