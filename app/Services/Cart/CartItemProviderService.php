<?php

namespace App\Services\Cart;

use App\Models\CartModel;
use App\Models\CartDetailModel;
use App\Converter\CartDetail\Projection\CartItemProjectionToResponseConverter;
use App\Dto\Response\Cart\Projection\CartItemProjectionResponse;

final class CartItemProviderService {

    private CartModel $cartModel;
    private CartDetailModel $cartDetailModel;
    private CartItemProjectionToResponseConverter $projectionResponseConverter;

    public function __construct() {
        $this->cartModel = new CartModel();
        $this->cartDetailModel = new CartDetailModel();
        $this->projectionResponseConverter = new CartItemProjectionToResponseConverter();
    }

    /**
     * @return CartItemProjectionResponse[]
     */
    public function getCartByUserId(int $userId): array
    {
        $cartEntity = $this->cartModel->findByUserId($userId);

        if ($cartEntity === null) {
            return []; 
        }

        $projections = $this->cartDetailModel->findCartItemProjections($cartEntity->getId());

        $responseList = [];
        foreach ($projections as $projection) {
            $responseList[] = $this->projectionResponseConverter->convert($projection);
        }

        return $responseList;
    }
}