<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class ITDashboardController extends Controller
{
    /**
     * Show all pending tickets.
     */
    public function index()
    {
        $pendingTickets = Ticket::whereNull('it_personnel_id')->get();

        return view('it.dashboard', compact('pendingTickets'));
    }

    /**
     * View pending tickets (optional, same as index).
     */
    public function pending()
    {
        $pendingTickets = Ticket::whereNull('it_personnel_id')->get();

        return view('it.pending', compact('pendingTickets'));
    }

    /**
     * Assign a ticket to the logged-in IT personnel.
     */
    public function assign($id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->it_personnel_id === null) {
            $ticket->it_personnel_id = Auth::id();
            $ticket->save();

            return redirect()->back()->with('success', 'Ticket assigned successfully!');
        }

        return redirect()->back()->with('error', 'This ticket has already been assigned.');
    }
}
