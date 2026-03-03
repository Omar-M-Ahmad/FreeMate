<?php

namespace App\Observers;

use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class ClientObserver
{
    /**
     * Handle the Client "updating" event.
     *
     * @param  \App\Models\Client  $client
     * @return void
     */
    public function updating(Client $client): void
    {
        // Delete the old avatar file from storage when a new one is uploaded
        if ($client->isDirty('avatar')) {
            $oldAvatar = $client->getOriginal('avatar');
            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }
        }
    }
}
