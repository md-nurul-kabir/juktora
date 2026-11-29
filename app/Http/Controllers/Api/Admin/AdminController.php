<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Shared\ReorderRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderRequest;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class AdminController extends Controller
{
    /** Shared list filters: search (EN+BN), missing_bn, active, per_page. */
    protected function filtered(Builder $query, Request $request, array $searchColumns = [], bool $translatedSearch = true): Builder
    {
        if ($request->filled('search') && $searchColumns) {
            $translatedSearch
                ? $query->searchTranslated($request->string('search')->limit(100)->toString(), $searchColumns)
                : $query->where(fn ($q) => collect($searchColumns)->each(fn ($c) => $q->orWhere($c, 'like', '%'.$request->string('search')->limit(100).'%')));
        }
        if ($request->boolean('missing_bn') && method_exists($query->getModel(), 'scopeMissingBn')) {
            $query->missingBn();
        }
        if ($request->filled('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        return $query;
    }

    protected function perPage(Request $request, int $default = 20): int
    {
        return max(1, min(100, (int) $request->input('per_page', $default)));
    }

    protected function reorderModel(ReorderRequest $request, ReorderRecords $action, string $modelClass): JsonResponse
    {
        $this->authorize('reorder', $modelClass);
        $action->handle($modelClass, $request->validated('ids'));

        return ApiResponse::success(message: 'Order saved.');
    }
}
