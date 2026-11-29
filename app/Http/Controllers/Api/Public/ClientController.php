<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ClientController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success(
            ClientResource::collection(Client::orderBy("sort_order")->orderBy("name")->get()),
            "Clients retrieved successfully."
        );
    }
}
