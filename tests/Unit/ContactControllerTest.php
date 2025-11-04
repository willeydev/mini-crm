<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\ContactController as ApiContactController;
use App\Http\Controllers\ContactController;
use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_contact()
    {
        $request = Mockery::mock(StoreContactRequest::class);
        $request->shouldReceive('validated')->once()->andReturn([
            'name' => 'Willey',
            'email' => 'willey@test.com',
            'phone' => '11999999999'
        ]);

        $controller = new ApiContactController();
        $response = $controller->store($request);

        $this->assertDatabaseHas('contacts', [
            'email' => 'willey@test.com'
        ]);
    }
}
