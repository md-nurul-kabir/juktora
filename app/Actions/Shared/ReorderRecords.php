<?php

namespace App\Actions\Shared;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ReorderRecords
{
    /** @param class-string<Model> $modelClass */
    public function handle(string $modelClass, array $ids, ?callable $scope = null): void
    {
        DB::transaction(function () use ($modelClass, $ids, $scope) {
            foreach (array_values($ids) as $index => $id) {
                $query = $modelClass::query()->whereKey($id);
                if ($scope) {
                    $scope($query);
                }
                $query->update(['sort_order' => $index + 1]);
            }
        });
    }
}
