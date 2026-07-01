<?php

namespace App\Controllers\Order;

use App\Dto\Request\Order\OrderRequest;
use App\Exception\Order\OrderInsufficientStockException;
use App\Exception\Order\InvalidOrderException;
use App\Exception\Order\OrderResourceNotFoundException;
use App\Services\Order\OrderCreatorService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Exception;

final class OrderPostController extends ResourceController 
{
    private OrderCreatorService $orderCreatorService;

    public function __construct() 
    {
        $this->orderCreatorService = new OrderCreatorService();
    }

    public function create(): ResponseInterface 
    {
        $json = $this->request->getJSON();

        if (empty($json) || !isset($json->userId) || !isset($json->items)) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => 'Estructura de petición inválida o datos ausentes.'
            ])->setStatusCode(400);
        }

        try {
            $orderRequest = OrderRequest::fromJson($json);

            $result = $this->orderCreatorService->execute($orderRequest);

            return $this->response->setJSON($result)->setStatusCode(201);

        } catch (OrderResourceNotFoundException $e) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => $e->getMessage()
            ])->setStatusCode(404);

        } catch (OrderInsufficientStockException | InvalidOrderException $e) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => $e->getMessage()
            ])->setStatusCode(400);

        } catch (Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'error'   => 'Ocurrió un error inesperado en el servidor al procesar la compra.'
            ])->setStatusCode(500);
        }
    }
}