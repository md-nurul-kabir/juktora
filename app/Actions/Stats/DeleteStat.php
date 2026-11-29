<?php

namespace App\Actions\Stats;

use App\Models\Stat;

class DeleteStat
{
    public function handle(Stat $stat): void
    {
        $stat->delete();
    }
}
