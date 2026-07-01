<?php

namespace App\Converter\CartDetail;

use App\Entity\CartDetail\CartDetail;
use App\Dto\Response\Cart\CartDetailResponse;

final class CartDetailToCartDetailResponseConverter {

    public function convert(CartDetail $detail): CartDetailResponse
    {
        return new CartDetailResponse(
            $detail->getId(),
            $detail->getCartId(),
            $detail->getProductId(),
            $detail->getQuantity()
        );
    }
}