<?php

namespace App\Events;

use App\Models\Contact;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class ContactScoreProcessed implements ShouldBroadcast
{
    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    public function broadcastOn()
    {
        return new Channel('contacts.' . $this->contact->id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->contact->id,
            'email' => $this->contact->email,
            'score' => $this->contact->score,
            'processed_at' => $this->contact->processed_at,
        ];
    }
}
