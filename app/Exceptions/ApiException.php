<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class ApiException extends Exception
{
    abstract public function statusCode(): int;
    abstract public function errorCode(): string;

    /** @var array<string, mixed> */
    protected array $details = [];

    public function withDetails(array $details): static
    {
        $this->details = $details;
        return $this;
    }

    public function details(): array
    {
        return $this->details;
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error'   => array_filter([
                'code'    => $this->errorCode(),
                'message' => $this->getMessage(),
                'details' => $this->details ?: null,
            ], fn ($v) => $v !== null),
        ], $this->statusCode());
    }
}
