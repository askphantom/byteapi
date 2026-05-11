<?php

namespace App\Traits;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


trait HttpResponseTrait{

    protected function success(array|JsonResource $data, string|null $message, int $code = 200): JsonResponse
    {
        $response = [
            "status" => "success",
            "message" => $message,
            "data" => $data,
        ];

        return response()->json($response, $code);
    }

    protected function error(array $data, string|null $message, Int $code = 500): JsonResponse
    {
        $response = [
            "status" => "error",
            "message" => $message,
        ];

        !$data ? "" : $response["data"] = $data;

        return response()->json($response, $code);
    }
}