<?php

namespace App\Actions\Clients;

use App\Data\ClientData;
use App\Models\Client;

class UpdateClient
{
    public function handle(Client $client, ClientData $data, ?string $logoPath = null): Client
    {
        $client->update([
            "name" => $data->name,
            "website" => $data->website,
            "country" => $data->country,
            "description" => $data->description,
            "logo" => $logoPath ?? $client->logo,
            "sort_order" => $data->sort_order ?? $client->sort_order,
        ]);

        return $client->fresh();
    }
}
