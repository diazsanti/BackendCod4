<?php

namespace App\Controllers\Category;

use App\Services\Category\CategoryDeleterService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class CategoryDeleteController extends ResourceController{

    private CategoryDeleterService $categoryDeleterService;

    public function __construct() {
        $this->categoryDeleterService = new CategoryDeleterService();
    }

    public function do(int $id): ResponseInterface
    {
        try {
            $db = \Config\Database::connect();
            $builder = $db->table('products');
            $count = $builder->where('category_id', $id)->countAllResults();

            if ($count > 0) {
                return $this->response->setJSON([
                    "error" => true,
                    "messages" => [
                        "error" => "No se puede eliminar la categoría porque tiene {$count} productos asociados. Reasígnalos o elimínalos primero."
                    ]
                ])->setStatusCode(400); 
            }

            $this->categoryDeleterService->delete($id);

            return $this->response->setJSON([
                "id" => $id,
                "success" => "Categoría eliminada con éxito."
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                "error" => true,
                "messages" => [
                    "error" => "Ocurrió un error interno en el servidor al intentar eliminar."
                ]
            ])->setStatusCode(500);
        }
    }
    
}