<?php

namespace App\Exceptions;

use Exception;

class CompanyHasRoutesException extends ApiException
{
    public function statusCode(): int { return 409; }
    public function errorCode(): string { return 'COMPANY_HAS_ROUTES'; }

    public function __construct()
    {
        parent::__construct('Нельзя удалить компанию, у которой есть маршруты.');
    }
}
