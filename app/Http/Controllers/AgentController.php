<?php

namespace App\Http\Controllers;


use App\Models\Agent;
use App\Models\TeamLeader;
use Illuminate\Http\Request;

class AgentController extends Controller
{
 public function create()
    {
        $teamLeaders = TeamLeader::all(); // needed for agent form
        return view('agents.create', compact('teamLeaders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:agents,Email',
            'team_leader_id' => 'required|exists:team_leaders,id',
        ]);

        Agent::create([
            'Name' => $request->input('full_name'),
            'Email' => $request->input('email'),
            'TeamLeaderID' => $request->input('team_leader_id'),
        ]);

        return redirect()->route('tickets.create')->with('success', 'Agent added successfully!');
    }
}
