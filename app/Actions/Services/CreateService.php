<?php

namespace App\Actions\Services;

use App\Actions\Shared\SaveRecord;
use App\Data\ServiceData;
use App\Models\Service;

class CreateService
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(ServiceData $data): Service
    {
        return $this->save->handle(new Service, $data, 'title');
    }
}
