<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

abstract class Controller
{
    public function successResponse(
        AnonymousResourceCollection|JsonResource|array $data = [],
        int $statusCode = Response::HTTP_OK
    ): JsonResponse {
        if (is_array($data) || empty($data)) {
            return response()->json(data: $data, status: $statusCode);
        }

        return $data->response()->setStatusCode($statusCode);
    }
}
