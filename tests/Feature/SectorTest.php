<?php

use App\Models\Service;
use Database\Seeders\SectorSeeder;
use Database\Seeders\ServiceSeeder;

it('lists sectors separately on the home payload and keeps admin edits when reseeded', function () {
    $this->seed([ServiceSeeder::class, SectorSeeder::class]);
    $data = $this->getJson('/api/v1/home')->json('data');
    expect($data['sectors'])->toHaveCount(5)->and(collect($data['featured_services'])->pluck('type')->unique()->all())->toBe(['service']);

    Service::where('slug', 'gym-management')->first()->update(['subdomain' => 'edited']);
    $this->seed(SectorSeeder::class);
    expect(Service::where('slug', 'gym-management')->value('subdomain'))->toBe('edited');
});
