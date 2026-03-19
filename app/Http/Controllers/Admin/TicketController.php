<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Customer;
use App\Models\Engineer;
use App\DTO\TicketDTO;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['customer', 'engineer'])->get();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $customers = Customer::all();
        $engineers = Engineer::whereDoesntHave('tickets', function ($query) {
            $query->where('status', '!=', 'completed');
        })->get();
        return view('admin.tickets.create', compact('customers', 'engineers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'required_level' => 'required|integer|between:1,5',
            'engineer_id' => 'nullable|exists:engineers,id',
        ]);

        // If engineer_id is not provided, find an available engineer
        if (!isset($validated['engineer_id'])) {
            $engineer = Engineer::where('level', $validated['required_level'])
                ->whereDoesntHave('tickets', function ($query) {
                    $query->where('status', '!=', 'completed');
                })
                ->first();

            if ($engineer) {
                $validated['engineer_id'] = $engineer->id;
            }
        }

        $ticketDTO = TicketDTO::fromArray($validated);
        Ticket::create($ticketDTO->toArray());

        return redirect()->route('admin.tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['customer', 'engineer']);
        return view('admin.tickets.show', compact('ticket'));
    }
}
