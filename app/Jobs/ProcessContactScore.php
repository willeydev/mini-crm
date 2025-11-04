<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Events\ContactScoreProcessed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessContactScore implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Contact $contact) {}

    public function handle(): void
    {
        sleep(2);
        $this->contact->update([
            'score' => rand(0, 100),
            'processed_at' => now(),
        ]);
        event(new ContactScoreProcessed($this->contact));
    }
}
