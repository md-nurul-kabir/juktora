<?php

namespace App\Actions\Clients;

use App\Data\ClientData;
use App\Models\Client;
use Illuminate\Http\UploadedFile;

class CreateClient
{
    public function __construct(private readonly SaveClient $save) {}

    public function handle(ClientData $data, ?UploadedFile $logo = null): Client
    {
        return $this->save->handle(new Client, $data, $logo);
    }
}
