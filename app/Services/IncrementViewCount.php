<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class IncrementViewCount
{
    public function handle(Model $model, ?string $ip): void
    {
        $key = 'view:'.class_basename($model).':'.$model->getKey().':'.hash('sha256', (string) $ip);
        if (Cache::add($key, true, now()->addMinutes(30))) {
            $model->increment('view_count');
            $model->refresh();
        }
    }
}
