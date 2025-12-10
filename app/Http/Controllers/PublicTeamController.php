<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class PublicTeamController extends Controller
{
    public function show($slug)
    {
        $team = Team::where('slug', $slug)->firstOrFail();

        // Calculate Financial Health
        // We can show current month and total
        $totalIncome = $team->financialRecords()->where('type', 'income')->sum('amount');
        $totalExpense = $team->financialRecords()->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $currentMonthIncome = $team->financialRecords()
            ->where('type', 'income')
            ->whereMonth('due_date', now()->month)
            ->whereYear('due_date', now()->year)
            ->sum('amount');

        $currentMonthExpense = $team->financialRecords()
            ->where('type', 'expense')
            ->whereMonth('due_date', now()->month)
            ->whereYear('due_date', now()->year)
            ->sum('amount');

        return view('public.team.show', compact(
            'team',
            'balance',
            'totalIncome',
            'totalExpense',
            'currentMonthIncome',
            'currentMonthExpense'
        ));
    }
}
