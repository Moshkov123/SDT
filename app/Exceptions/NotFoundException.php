<?php

namespace App\Exceptions;

use Exception;

class NotFoundException extends Exception
{
     public function statusCode(): int { return 404; }
    public function errorCode(): string { return 'NOT_FOUND'; }
}
