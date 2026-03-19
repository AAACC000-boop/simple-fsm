<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Engineer;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        // Get the authenticated engineer
        $engineer = Engineer::where('user_id', auth()->id())->first();
        
        if (!$engineer) {
            abort(403, 'Engineer profile not found.');
        }
        
        $status = $request->input('status');
        $tickets = Ticket::where('engineer_id', $engineer->id)
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->with('customer')
            ->get();
        
        return view('engineer.tickets.index', compact('tickets', 'status'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['customer', 'engineer']);
        return view('engineer.tickets.show', compact('ticket'));
    }

    public function accept(Ticket $ticket)
    {
        $ticket->update([
            'status' => 'in_progress',
            'start_time' => Carbon::now(),
        ]);

        return redirect()->route('engineer.tickets.show', $ticket)->with('success', 'Ticket accepted successfully.');
    }

    public function reject(Ticket $ticket)
    {
        // Check if there are other available engineers
        $otherEngineer = Engineer::where('id', '!=', $ticket->engineer_id)
            ->where('level', $ticket->required_level)
            ->whereDoesntHave('tickets', function ($query) {
                $query->where('status', '!=', 'completed');
            })
            ->first();

        if (!$otherEngineer) {
            return redirect()->route('engineer.tickets.show', $ticket)->with('error', 'Cannot reject ticket: no other available engineers.');
        }

        $ticket->update([
            'engineer_id' => $otherEngineer->id,
        ]);

        return redirect()->route('engineer.tickets.index')->with('success', 'Ticket rejected and reassigned.');
    }

    public function complete(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'solution' => 'required|string|min:10',
        ]);

        $ticket->update([
            'status' => 'completed',
            'end_time' => Carbon::now(),
            'solution' => $validated['solution'],
        ]);

        return redirect()->route('engineer.tickets.show', $ticket)->with('success', 'Ticket completed successfully.');
    }
}
