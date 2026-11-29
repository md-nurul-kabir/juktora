<?php

namespace App\Actions\Clients;

use App\Data\ClientData;
use App\Models\Client;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Throwable;

class SaveClient
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(Client $client, ClientData $data, ?UploadedFile $logo = null, bool $removeLogo = false): Client
    {
        $old = $client->logo;
        $new = $logo ? $this->media->store($logo, 'clients') : null;

        try {
            $client->fill($data->toArray());
            if ($new) {
                $client->logo = $new;
            } elseif ($removeLogo) {
                $client->logo = null;
            }
            if (! $client->exists && empty($data->toArray()['sort_order'])) {
                $client->sort_order = Client::nextSortOrder();
            }
            $client->save();
        } catch (Throwable $e) {
            $this->media->delete($new);

            throw $e;
        }

        if ($old && ($new || $removeLogo)) {
            $this->media->delete($old);
        }

        return $client;
    }
}
