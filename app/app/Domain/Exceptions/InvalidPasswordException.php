<?php

namespace App\Domain\Exceptions;

use Exception;

class InvalidPasswordException extends Exception
{
    protected $message = 'Senha invalida';
}
