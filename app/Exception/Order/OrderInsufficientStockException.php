<?php

namespace App\Exception\Order;

use Exception;
use Throwable;

final class OrderInsufficientStockException extends Exception 
{
    public function __construct(
        string $message = "No hay suficiente stock disponible para completar la solicitud.",
        int $code = 400,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}