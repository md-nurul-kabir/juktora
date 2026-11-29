<?php

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ApiResponse
{
    /**
     * Standard success response shape: { message, data }
     */
    public static function success(
        JsonResource|ResourceCollection|Collection|Arrayable|array|null $data = null,
        string $message = 'Success.',
        int $status = 200
    ): JsonResponse {
        // Keep JsonResources intact so their request-aware serialization runs,
        // while allowing Eloquent models and other Arrayable values in the
        // standard response envelope.
        $payload = $data instanceof JsonResource
            ? $data
            : ($data instanceof Arrayable ? $data->toArray() : $data);

        return response()->json([
            'message' => $message,
            'data' => $payload,
        ], $status);
    }

    /**
     * Success response for a paginated resource collection.
     * Laravel only auto-attaches pagination meta/links when a resource
     * collection is returned directly from a controller — since we wrap
     * everything in our own {message, data} envelope, that meta gets lost
     * unless we rebuild it explicitly here.
     */
    public static function paginated(
        \Illuminate\Http\Resources\Json\ResourceCollection $collection,
        string $message = 'Retrieved successfully.'
    ): JsonResponse {
        $paginator = $collection->resource;

        return response()->json([
            'message' => $message,
            'data' => [
                'data' => $collection,
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ]);
    }


    /**
     * Standard error response shape: { message, errors }
     */
    public static function error(
        Throwable $e
    ): JsonResponse {

        DB::rollBack();
        Log::error($e->getMessage(), ['exception' => $e]);

        return response()->json(['message' => 'something went wrong.', ], 500);
    }
}
