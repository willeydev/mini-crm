<?php

namespace Tests\Unit;

use App\Events\ContactScoreProcessed;
use App\Jobs\ProcessContactScore;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ProcessContactScoreJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_assigns_score_and_dispatches_event()
    {
        Event::fake();

        $contact = Contact::create([
            'name' => 'Willey',
            'email' => 'willey@test.com',
            'phone' => '11999999999'
        ]);

        $job = new ProcessContactScore($contact);
        $job->handle();

        $contact->refresh();

        $this->assertIsInt($contact->score);
        $this->assertNotNull($contact->processed_at);

        Event::assertDispatched(ContactScoreProcessed::class, function ($event) use ($contact) {
            return $event->contact->id === $contact->id;
        });
    }
}
