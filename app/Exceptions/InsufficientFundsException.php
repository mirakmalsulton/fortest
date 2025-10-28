<?php

namespace App\Exceptions;

use Exception;

class InsufficientFundsException extends Exception
{
    protected $message = 'Недостаточно средств для выполнения операции';
    protected $code = 409;
}
