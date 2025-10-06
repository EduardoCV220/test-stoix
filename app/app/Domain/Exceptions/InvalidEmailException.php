<?php

namespace App\Domain\Exceptions;

use Exception;

class InvalidEmailException extends Exception
{
    protected $message = 'Email Invalido.';
}
