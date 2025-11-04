<?php

namespace App\Observers;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactObserver
{
    public function saving(Contact $contact): void
    {
        $contact->phone = preg_replace('/\D/', '', $contact->phone);
    }

    public function created(Contact $contact): void
    {
        Log::info('Contact created: ' . $contact->id);
    }
}
