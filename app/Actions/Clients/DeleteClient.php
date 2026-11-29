<?php

namespace App\Actions\Clients;

use App\Models\Client;
use App\Services\MediaService;

class DeleteClient
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(Client $client): void
    {
        $logo = $client->logo;
        $client->delete();
        $this->media->delete($logo);
    }
}
