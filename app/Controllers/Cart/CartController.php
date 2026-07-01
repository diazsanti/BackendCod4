<?php 

namespace App\Controllers\Cart;

use App\Dto\Request\Cart\CartItemRequest;
use App\Services\Cart\CartItemAdderService;
use App\Services\Cart\CartItemProviderService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\CartModel;
use App\Models\CartDetailModel;
use App\Entity\CartDetail\CartDetail;
use Exception;

final class CartController extends ResourceController {

    private CartItemAdderService $cartItemAdderService;
    private CartItemProviderService $cartItemProviderService;
    private CartModel $cartModel;
    private CartDetailModel $cartDetailModel;

    public function __construct() {
        $this->cartItemAdderService = new CartItemAdderService();
        $this->cartItemProviderService = new CartItemProviderService();
        $this->cartModel = new CartModel();
        $this->cartDetailModel = new CartDetailModel();
    }


    public function add(): ResponseInterface
    {
        try {
            $request = $this->getRequest();

            $response = $this->cartItemAdderService->add($request);

            return $this->response->setJSON($response)->setStatusCode(200);

        } catch (\RuntimeException $e) {

            return $this->response->setJSON([
                'status'  => 400,
                'error'   => true,
                'messages' => [
                    'error' => $e->getMessage()
                ]
            ])->setStatusCode(400);

        } catch (Exception $e) {
            return $this->response->setJSON([
                'status' => 500,
                'error' => 'Internal Server Error',
                'message' => 'Ocurrió un error inesperado al procesar el carrito.'
            ])->setStatusCode(500);
        }
    }

    public function show($userId = null): ResponseInterface
    {
        try {
            if ($userId === null) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Id de usuario requerido'])->setStatusCode(400);
            }

            $response = $this->cartItemProviderService->getCartByUserId((int) $userId);

            return $this->response->setJSON($response);

        } catch (Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()])->setStatusCode(400);
        }
    }

    private function getRequest(): CartItemRequest
    {
        $clientRequest = $this->request->getJSON();

        return new CartItemRequest(
            (int) $clientRequest->userId,
            (int) $clientRequest->productId,
            (int) ($clientRequest->quantity ?? 1) 
        );
    }

    public function remove()
    {
        $json = $this->request->getJSON();
        $userId = $json->userId ?? null;
        $productId = $json->productId ?? null;

        if (!$userId || !$productId) {
            return $this->response->setJSON(['error' => 'Parámetros faltantes'])->setStatusCode(400);
        }

        $cartEntity = $this->cartModel->findByUserId($userId);
        if (!$cartEntity) {
            return $this->response->setJSON(['error' => 'Carrito no encontrado'])->setStatusCode(404);
        }

        $cartId = $cartEntity->getId();
        $detailEntity = $this->cartDetailModel->findSpecificItem($cartId, $productId);

        if (!$detailEntity) {
            return $this->response->setJSON(['error' => 'El producto no está en el carrito'])->setStatusCode(404);
        }

        $currentQuantity = $detailEntity->getQuantity(); //

        if ($currentQuantity > 1) {
            
            $newQuantity = $currentQuantity - 1;
            $detailEntity->changeQuantity($newQuantity); //
            
            $this->cartDetailModel->update($detailEntity);
            
            $response = ['status' => 'updated', 'quantity' => $newQuantity];
        } else {
            $this->cartDetailModel->delete($detailEntity->getId()); //
            
            $response = ['status' => 'deleted', 'quantity' => 0];
        }

        return $this->response->setJSON($response);
    }

    public function deleteItem()
    {
        $json = $this->request->getJSON();
        $userId = $json->userId ?? null;
        $productId = $json->productId ?? null;

        if (!$userId || !$productId) {
            return $this->response->setJSON(['error' => 'Parámetros faltantes'])->setStatusCode(400);
        }

        $cartEntity = $this->cartModel->findByUserId($userId);
        if (!$cartEntity) {
            return $this->response->setJSON(['error' => 'Carrito no encontrado'])->setStatusCode(404);
        }

        $cartId = $cartEntity->getId();
        $detailEntity = $this->cartDetailModel->findSpecificItem($cartId, $productId);

        if (!$detailEntity) {
            return $this->response->setJSON(['error' => 'El producto no está en el carrito'])->setStatusCode(404);
        }

        $this->cartDetailModel->delete($detailEntity->getId());
        
        return $this->response->setJSON(['status' => 'deleted', 'quantity' => 0]);
    }
}
