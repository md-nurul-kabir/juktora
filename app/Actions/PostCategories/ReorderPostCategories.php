<?php

namespace App\Actions\PostCategories;

use App\Models\PostCategory;
use Illuminate\Support\Facades\DB;

class ReorderPostCategories
{
    public function handle(array $ids): void
    {
        DB::transaction(function () use ($ids) { foreach ($ids as $index => $id) PostCategory::whereKey($id)->update(['sort_order' => $index + 1]); });
    }
}
