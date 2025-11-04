<?php

namespace Tests\Unit;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_contact()
    {
        $contact = Contact::create([
            'name' => 'Willey',
            'email' => 'willey@test.com',
            'phone' => '11999999999'
        ]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'willey@test.com'
        ]);
    }

    public function test_score_defaults_to_zero()
    {
        $contact = Contact::create([
            'name' => 'Alice',
            'email' => 'alice@test.com',
            'phone' => '11988888888'
        ]);

        $this->assertEquals(0, $contact->score);
    }
}
