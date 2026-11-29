<?php

namespace App\Actions\ProductCategories;

use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;

class ReorderProductCategories
{
    public function handle(array $ids): void
    {
        DB::transaction(function () use ($ids) {
            foreach ($ids as $index => $id) ProductCategory::whereKey($id)->update(['sort_order' => $index + 1]);
        });
    }
}
