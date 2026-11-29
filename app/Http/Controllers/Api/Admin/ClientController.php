<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Clients\CreateClient;
use App\Actions\Clients\DeleteClient;
use App\Actions\Clients\UpdateClient;
use App\Data\ClientData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Support\ApiResponse;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize("manage", Client::class);

        $clients = Client::when($request->filled("search"), fn ($q) => $q->where("name", "like", "%{$request->string('search')}%"))
            ->latest()
            ->paginate($request->integer("per_page", 15));

        return ApiResponse::paginated(ClientResource::collection($clients), "Clients retrieved successfully.");
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $logoPath = $request->file("logo") ? app(MediaService::class)->store($request->file('logo'), 'clients') : null;

        $client = (new CreateClient())->handle(ClientData::from(collect($request->validated())->except('logo')->all()), $logoPath);

        return ApiResponse::success(new ClientResource($client), "Client created successfully.", 201);
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize("manage", Client::class);

        return ApiResponse::success(new ClientResource($client), "Client retrieved successfully.");
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $logoPath = $request->file("logo") ? app(MediaService::class)->replace($client->logo, $request->file('logo'), 'clients') : null;

        $client = (new UpdateClient())->handle($client, ClientData::from(collect($request->validated())->except('logo')->all()), $logoPath);

        return ApiResponse::success(new ClientResource($client), "Client updated successfully.");
    }

    public function destroy(Client $client): JsonResponse
    {
        $this->authorize("manage", Client::class);

        (new DeleteClient())->handle($client);

        return ApiResponse::success(message: "Client deleted successfully.");
    }
}
