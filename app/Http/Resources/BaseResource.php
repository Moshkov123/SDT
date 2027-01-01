<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseResource extends JsonResource
{

    public static $wrap = null;

    /** Код ответа по умолчанию */
    protected int $statusCode = 200;

    public function withResponse($request, $response): void
    {
        $response->setStatusCode($this->statusCode);
    }

    public function toResponse($request)
    {
        return response()->json([
            'success' => true,
            'data'    => $this->resolve($request),
        ], $this->statusCode);
    }

    public function setStatusCode(int $code): static
    {
        $this->statusCode = $code;

        return $this;
    }

     public static function message(string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'message' => $message,
            ],
        ], $status);
    }
}