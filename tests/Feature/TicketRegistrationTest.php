<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_concert_info(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_can_register_ticket(): void
    {
        $response = $this->post('/tickets', [
            'name' => 'John Doe',
            'phone' => '08123456789',
            'email' => 'john@example.com',
            'category' => 'VIP',
        ]);

        $response->assertRedirect('/');

        $ticket = Ticket::first();
        $this->assertNotNull($ticket);
        $this->assertEquals('John Doe', $ticket->name);
        $this->assertEquals(500000, $ticket->price);
        $this->assertNotNull($ticket->ticket_id);
        $this->assertStringStartsWith('TKT-', $ticket->ticket_id);
    }

    public function test_validation_fails_on_missing_fields(): void
    {
        $response = $this->post('/tickets', []);

        $response->assertSessionHasErrors(['name', 'phone', 'email', 'category']);
    }

    public function test_validation_fails_on_invalid_category(): void
    {
        $response = $this->post('/tickets', [
            'name' => 'John',
            'phone' => '08123456789',
            'email' => 'john@example.com',
            'category' => 'VVIP',
        ]);

        $response->assertSessionHasErrors(['category']);
    }
}
