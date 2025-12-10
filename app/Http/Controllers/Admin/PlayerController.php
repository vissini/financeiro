<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        // Assuming we have middleware to set 'current_team' or we pick from user
        // For MVP without middleware yet, we get the first team of the user or passed via query
        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) {
            abort(403, 'No team assigned.');
        }

        $players = $team->players()->orderBy('name')->get();

        return view('admin.players.index', compact('team', 'players'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id', // Should verify ownership
            'phone' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,injured',
        ]);

        // Security check: ensure user owns the team
        if (!$request->user()->teams()->where('teams.id', $validated['team_id'])->exists()) {
             abort(403);
        }

        Player::create($validated);

        return redirect()->back()->with('success', 'Jogador cadastrado com sucesso!');
    }

    public function update(Request $request, Player $player)
    {
        // Security check
        if (!$request->user()->teams()->where('teams.id', $player->team_id)->exists()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,injured',
        ]);

        $player->update($validated);

        return redirect()->back()->with('success', 'Jogador atualizado com sucesso!');
    }
}
