<?php

namespace App\Actions\Pricing;

use App\Actions\Shared\SaveRecord;
use App\Data\PricingPlanData;
use App\Models\PricingPlan;

class UpdatePricingPlan
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(PricingPlan $plan, PricingPlanData $data): PricingPlan
    {
        return $this->save->handle($plan, $data, 'name');
    }
}
