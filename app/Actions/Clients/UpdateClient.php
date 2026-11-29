<?php

namespace App\Actions\Clients;

use App\Data\ClientData;
use App\Models\Client;
use Illuminate\Http\UploadedFile;

class UpdateClient
{
    public function __construct(private readonly SaveClient $save) {}

    public function handle(Client $client, ClientData $data, ?UploadedFile $logo = null, bool $removeLogo = false): Client
    {
        return $this->save->handle($client, $data, $logo, $removeLogo);
    }
}
