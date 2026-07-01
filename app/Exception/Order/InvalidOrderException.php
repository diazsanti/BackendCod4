<?php

namespace App\Exception\Order;

use Exception;
use Throwable;

final class InvalidOrderException extends Exception 
{
    public function __construct(
        string $message = "La orden no cumple con los requisitos mínimos para ser procesada.",
        int $code = 400,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}