<?php

namespace App\Exception\Order;

use Exception;
use Throwable;

final class OrderResourceNotFoundException extends Exception 
{
    public function __construct(
        string $message = "El recurso solicitado no fue encontrado.",
        int $code = 404,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}