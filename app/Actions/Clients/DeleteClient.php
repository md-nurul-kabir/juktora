<?php

namespace App\Actions\Clients;

use App\Models\Client;
use App\Services\MediaService;

class DeleteClient
{
    public function handle(Client $client): void
    {
        $client->posts()->detach();
        app(MediaService::class)->delete($client->logo);
        $client->delete();
    }
}
