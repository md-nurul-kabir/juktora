<?php

namespace App\Actions\Stats;

use App\Actions\Shared\SaveRecord;
use App\Data\StatData;
use App\Models\Stat;

class CreateStat
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(StatData $data): Stat
    {
        return $this->save->handle(new Stat, $data);
    }
}
