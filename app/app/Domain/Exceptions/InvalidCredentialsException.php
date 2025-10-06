<?php

namespace App\Domain\Exceptions;

use Exception;

class InvalidCredentialsException extends Exception
{
    protected $message = "Creddenciais inválidas";
}
