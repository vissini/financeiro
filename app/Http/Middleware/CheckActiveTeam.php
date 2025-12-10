<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveTeam
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();
        $activeTeamId = session('active_team_id');
        $activeTeam = null;

        if ($activeTeamId) {
            $activeTeam = $user->teams()->find($activeTeamId);
        }

        if (!$activeTeam) {
            // Fallback to first team
            $activeTeam = $user->teams()->first();
            if ($activeTeam) {
                session(['active_team_id' => $activeTeam->id]);
            }
        }

        // Avoid redirect loop if creating/storing team
        if (!$activeTeam && !$request->routeIs('admin.teams.create') && !$request->routeIs('admin.teams.store')) {
             return redirect()->route('admin.teams.create')->with('warning', 'Você precisa criar um time primeiro.');
        }

        if ($activeTeam) {
            // Share with all views
            view()->share('activeTeam', $activeTeam);
        }

        return $next($request);
    }
}
