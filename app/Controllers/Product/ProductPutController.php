<?php 

namespace App\Controllers\Product;

use App\Dto\Request\Product\ProductRequest;
use App\Services\Product\ProductUpdaterService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class ProductPutController extends ResourceController {
    private ProductUpdaterService $productUpdaterService;
    public function __construct(){
        $this->productUpdaterService = new ProductUpdaterService();
    }

    public function put(int $id): ResponseInterface
    {
        $request = $this->getRequest();
        $response = $this->productUpdaterService->update($request, $id);
        return $this->response->setJSON($response);
    }

    private function getRequest(): ProductRequest
    {
        $request = $this->request->getJSON();
        return new ProductRequest(
            $request->name,
            $request->description,
            $request->price,
            $request->stock,
            $request->image_url,
            $request->category_id
        );
    }
}