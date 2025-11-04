<?php

namespace App\Listeners;

use App\Events\ContactScoreProcessed;
use Illuminate\Support\Facades\Log;

class LogContactScore
{
    public function handle(ContactScoreProcessed $event): void
    {
        Log::channel('daily')->info('Contact processed', [
            'id' => $event->contact->id,
            'email' => $event->contact->email,
            'score' => $event->contact->score,
            'time' => now()->toDateTimeString(),
        ]);
    }
}
