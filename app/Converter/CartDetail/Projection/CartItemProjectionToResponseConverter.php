<?php

namespace App\Converter\CartDetail\Projection;

use App\Entity\CartDetail\Projection\CartItemProjection;
use App\Dto\Response\Cart\Projection\CartItemProjectionResponse;

final class CartItemProjectionToResponseConverter {

    public function convert(CartItemProjection $projection): CartItemProjectionResponse
    {
        return new CartItemProjectionResponse(
            $projection->getId(),
            $projection->getCartId(),
            $projection->getProductId(),
            $projection->getQuantity(),
            $projection->getProductName(),
            $projection->getProductPrice(),
            $projection->getSubtotal(), 
            $projection->getProductStock()
        );
    }
}