<?php

namespace App\Actions\Pricing;

use App\Models\PricingPlan;

class DeletePricingPlan
{
    public function handle(PricingPlan $plan): void
    {
        $plan->delete();
    }
}
