<?php

namespace App\Domain\Exceptions;

use DomainException;

class InvalidNameException extends DomainException
{
    protected $message = 'Nome Invalido.';
}
