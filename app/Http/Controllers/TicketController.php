<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(Ticket::CATEGORIES))],
        ]);

        $ticket = Ticket::create($validated);

        return redirect('/')->with('ticket_id', $ticket->ticket_id);
    }
}
