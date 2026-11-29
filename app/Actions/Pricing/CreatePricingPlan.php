<?php

namespace App\Actions\Pricing;

use App\Actions\Shared\SaveRecord;
use App\Data\PricingPlanData;
use App\Models\PricingPlan;

class CreatePricingPlan
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(PricingPlanData $data): PricingPlan
    {
        return $this->save->handle(new PricingPlan, $data, 'name');
    }
}
