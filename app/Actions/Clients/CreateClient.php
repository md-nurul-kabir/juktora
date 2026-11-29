<?php

namespace App\Actions\Clients;

use App\Data\ClientData;
use App\Models\Client;
use App\Services\UniqueSlug;

class CreateClient
{
    public function handle(ClientData $data, ?string $logoPath = null): Client
    {
        return Client::create([
            "name" => $data->name,
            "slug" => app(UniqueSlug::class)->make($data->name, Client::class),
            "website" => $data->website,
            "country" => $data->country,
            "description" => $data->description,
            "logo" => $logoPath,
            "sort_order" => $data->sort_order ?? 0,
        ]);
    }
}
