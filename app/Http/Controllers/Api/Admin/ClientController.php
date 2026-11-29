<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Clients\CreateClient;
use App\Actions\Clients\DeleteClient;
use App\Actions\Clients\UpdateClient;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\ClientRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminClientResource;
use App\Models\Client;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Client::class);
        $query = $this->filtered(Client::query(), $request, ['name'], translatedSearch: false)->ordered();

        return ApiResponse::paginated(AdminClientResource::collection($query->paginate($this->perPage($request))), 'Clients retrieved successfully.');
    }

    public function store(ClientRequest $request, CreateClient $action): JsonResponse
    {
        return ApiResponse::success(new AdminClientResource($action->handle($request->toData(), $request->file('logo'))), 'Client created successfully.', 201);
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return ApiResponse::success(new AdminClientResource($client), 'Client retrieved successfully.');
    }

    public function update(ClientRequest $request, Client $client, UpdateClient $action): JsonResponse
    {
        return ApiResponse::success(new AdminClientResource($action->handle($client, $request->toData(), $request->file('logo'), $request->boolean('remove_logo'))->refresh()), 'Client updated successfully.');
    }

    public function destroy(Client $client, DeleteClient $action): JsonResponse
    {
        $this->authorize('delete', $client);
        $action->handle($client);

        return ApiResponse::success(message: 'Client deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, Client::class);
    }
}
