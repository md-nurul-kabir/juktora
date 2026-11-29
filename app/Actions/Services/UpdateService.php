<?php

namespace App\Actions\Services;

use App\Actions\Shared\SaveRecord;
use App\Data\ServiceData;
use App\Models\Service;

class UpdateService
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(Service $service, ServiceData $data): Service
    {
        return $this->save->handle($service, $data, 'title');
    }
}
