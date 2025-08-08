<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\TeamLeader;
use App\Models\Production;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Show the ticket form
    public function create()
    {
        return view('tickets.create');
    }

    // Show all pending tickets
    public function showPending()
    {
        $pendingTickets = Ticket::where('status', 'pending')->get();

        return view('tickets.pending', compact('pendingTickets'));
    }

    // Store the ticket
    public function store(Request $request)
    {
        $validated = $request->validate([
            'agent_name' => 'required|string|max:255',
            'team_leader_name' => 'required|string|max:255',
            'production_name' => 'required|string|max:255',
            'component' => 'nullable|string|max:255',
            'issue_description' => 'required|string',
        ]);

        // Create or retrieve the Production
        $production = Production::firstOrCreate([
            'name' => $validated['production_name'],
        ]);

        // Create or retrieve the Team Leader under that Production
        $teamLeader = TeamLeader::firstOrCreate(
            [
                'name' => $validated['team_leader_name'],
                'production_id' => $production->id,
            ]
        );

        // Create or retrieve the Agent under that Team Leader
        $agent = Agent::firstOrCreate(
            ['name' => $validated['agent_name']],
            ['team_leader_id' => $teamLeader->id]
        );

        // Create the Ticket
        $ticket = Ticket::create([
            'agent_id' => $agent->id,
            'team_leader_id' => $teamLeader->id,
            'production_id' => $production->id,
            'component' => $validated['component'] ?? null,
            'issue_description' => $validated['issue_description'],
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Ticket submitted successfully.');
    }
}
