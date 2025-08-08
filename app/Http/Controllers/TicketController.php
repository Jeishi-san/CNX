<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\TeamLeader;
use App\Models\Production;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Show the ticket submission form
    public function create()
    {
        return view('tickets.create');
    }

    // Store a new ticket
    public function store(Request $request)
    {
   $validated = $request->validate([
    'ticket_number' => 'required|string|unique:tickets,ticket_number|max:255',
    'agent_name' => 'required|string|max:255',
    'agent_email' => 'required|email|max:255',
    'team_leader_name' => 'required|string|max:255',
    'production_name' => 'required|string|max:255',
    'component' => 'nullable|string|max:255',
    'issue_description' => 'required|string',
    'components' => 'nullable|array',
    'components.*' => 'exists:components,id',
]);


        // Get or create the production
        $production = Production::firstOrCreate([
            'name' => $validated['production_name'],
        ]);

        // Get or create the team leader under this production
        $teamLeader = TeamLeader::firstOrCreate(
            [
                'name' => $validated['team_leader_name'],
                'production_id' => $production->id,
            ]
        );

        // Get or create the agent under this team leader
     $agent = Agent::firstOrCreate(
    ['email' => $validated['agent_email']],
    [
        'name' => $validated['agent_name'],
        'team_leader_id' => $teamLeader->id,
    ]
);


        // Create the ticket
    $ticket = Ticket::create([
    'ticket_number' => $validated['ticket_number'],
    'agent_id' => $agent->id,
    'team_leader_id' => $teamLeader->id,
    'production_id' => $production->id,
    'component' => $validated['component'] ?? null,
    'issue_description' => $validated['issue_description'],
    'status' => 'pending',
]);


        return redirect()->back()->with('success', 'Ticket submitted successfully.');
    }

    // Show all pending tickets
    public function showPending()
    {
        $pendingTickets = Ticket::with(['agent', 'teamLeader', 'production'])
            ->where('status', 'pending')
            ->get();

        return view('tickets.pending', compact('pendingTickets'));
    }
}
