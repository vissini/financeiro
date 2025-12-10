<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $teams = $request->user()->teams;
        return view('admin.teams.index', compact('teams'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_fee' => 'required|numeric|min:0',
            'logo' => 'nullable|image|max:2048', // 2MB Max
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'button_color' => 'nullable|string|max:7',
            'text_color' => 'nullable|string|max:7',
        ]);

        $slug = Str::slug($validated['name']);

        // Ensure unique slug
        $count = Team::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('teams', 'public');
        }

        $team = Team::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'monthly_fee' => $validated['monthly_fee'],
            'logo_path' => $logoPath,
            'primary_color' => $validated['primary_color'] ?? '#4f46e5',
            'secondary_color' => $validated['secondary_color'] ?? '#ffffff',
            'button_color' => $validated['button_color'] ?? '#4f46e5',
            'text_color' => $validated['text_color'] ?? '#111827',
        ]);

        // Attach user as owner (assuming pivot 'role' column exists or just attach)
        // Based on User model relation: $this->belongsToMany(Team::class)->withPivot('role')
        $request->user()->teams()->attach($team->id, ['role' => 'owner']);

        // Set as active team immediately
        session(['active_team_id' => $team->id]);

        return redirect()->route('admin.teams.index')->with('success', 'Time criado com sucesso!');
    }

    public function edit(Team $team)
    {
        // Policy check usually goes here, for now assumes user can edit their teams
        if (!$team->users->contains(auth()->id())) {
             abort(403);
        }

        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        if (!$team->users->contains(auth()->id())) {
             abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_fee' => 'required|numeric|min:0',
            'logo' => 'nullable|image|max:2048',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'button_color' => 'nullable|string|max:7',
            'text_color' => 'nullable|string|max:7',
        ]);

        $data = [
            'name' => $validated['name'],
            'monthly_fee' => $validated['monthly_fee'],
            'primary_color' => $validated['primary_color'] ?? $team->primary_color,
            'secondary_color' => $validated['secondary_color'] ?? $team->secondary_color,
            'button_color' => $validated['button_color'] ?? $team->button_color,
            'text_color' => $validated['text_color'] ?? $team->text_color,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($team->logo_path) {
                Storage::disk('public')->delete($team->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('teams', 'public');
        }

        $team->update($data);

        return redirect()->route('admin.teams.index')->with('success', 'Time atualizado com sucesso!');
    }

    public function destroy(Team $team)
    {
        if (!$team->users->contains(auth()->id())) {
             abort(403);
        }

        // Detach all users
        $team->users()->detach();
        $team->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Time removido com sucesso!');
    }

    public function switch(Request $request, $id)
    {
        $team = $request->user()->teams()->findOrFail($id);

        session(['active_team_id' => $team->id]);

        return redirect()->back()->with('success', "Alternado para o time {$team->name}");
    }

    public function updateShareToken(Request $request, Team $team)
    {
        // Simple authorization check
        if (!$team->users->contains(auth()->id())) {
             abort(403);
        }

        $team->update([
            'share_token' => Str::random(32),
        ]);

        return redirect()->back()->with('success', 'Link de acesso público gerado com sucesso!');
    }
}
