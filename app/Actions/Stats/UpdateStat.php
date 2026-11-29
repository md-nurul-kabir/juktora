<?php

namespace App\Actions\Stats;

use App\Actions\Shared\SaveRecord;
use App\Data\StatData;
use App\Models\Stat;

class UpdateStat
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(Stat $stat, StatData $data): Stat
    {
        return $this->save->handle($stat, $data);
    }
}
