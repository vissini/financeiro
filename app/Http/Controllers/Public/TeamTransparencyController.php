<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TeamTransparencyController extends Controller
{
    public function show(Request $request, $token)
    {
        $team = Team::where('share_token', $token)->firstOrFail();

        // Ensure we are in the correct year context, defaulting to current
        $year = date('Y');

        // 1. Current Balance (All time, excluding closing records for consistency)
        // Similar logic to DashboardController
        $totalIncomeAll = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'income')
            ->where('category', '!=', 'Fechamento Anual')
            ->whereNotNull('paid_date')
            ->sum('amount');

        $totalExpenseAll = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'expense')
            ->where('category', '!=', 'Fechamento Anual')
            ->whereNotNull('paid_date')
            ->sum('amount');

        $currentBalance = $totalIncomeAll - $totalExpenseAll;

        // 2. Year Stats
        $yearIncome = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'income')
            ->whereYear('due_date', $year)
            ->whereNotNull('paid_date')
            ->sum('amount');

        $yearExpense = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'expense')
            ->whereYear('due_date', $year)
            ->whereNotNull('paid_date')
            ->sum('amount');

        // 3. Payment List Logic
        $currentYearActual = date('Y');
        $selectedYear = $currentYearActual;

        // Handle Inputs
        $selectedPlayerId = $request->input('player_id');
        $selectedMonth = $request->input('month');

        // Default to current month if NO filters provided at all (first load)
        if (!$request->has('month') && !$request->has('player_id')) {
            $selectedMonth = date('m');
        }
        // If 'month' is provided but empty, it means 'All Months' -> null
        if ($selectedMonth === '') {
            $selectedMonth = null;
        }

        $allPlayers = $team->players()->where('status', 'active')->orderBy('name')->get();
        $playerStatus = collect();

        // Detect players with debts from previous years
        $pastOverduePlayerIds = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'income')
            ->where('category', 'mensalidade')
            ->whereYear('due_date', '<', $currentYearActual)
            ->whereNull('paid_date')
            ->pluck('player_id')
            ->unique()
            ->toArray();

        // SCENARIO 1: Specific Player selected, All Months (Month is null)
        if ($selectedPlayerId && is_null($selectedMonth)) {
            $player = $allPlayers->where('id', $selectedPlayerId)->first();

            if ($player) {
                foreach (range(1, 12) as $m) {
                    $statusData = $this->calculateStatus($team->id, $player->id, $selectedYear, $m);
                    $playerStatus->push([
                        'label' => ucfirst(Carbon::create()->month($m)->translatedFormat('F')),
                        'sub_label' => $player->name, // Optional context
                        'status' => $statusData['status'],
                        'payment_method' => $statusData['payment_method'],
                        'has_past_overdue' => in_array($player->id, $pastOverduePlayerIds)
                    ]);
                }
                // Determine if THIS player has past overdue for the global view context
                // We'll handle visual layout in Blade.
            }
        }
        // SCENARIO 2: Specific Month selected (or defaulted), All or Specific Player
        // OR Both selected (Specific Player + Specific Month)
        elseif ($selectedMonth) {

            $playersToCheck = $allPlayers;
            if ($selectedPlayerId) {
                $playersToCheck = $allPlayers->where('id', $selectedPlayerId);
            }

            foreach ($playersToCheck as $player) {
                $statusData = $this->calculateStatus($team->id, $player->id, $selectedYear, $selectedMonth);
                $playerStatus->push([
                    'label' => $player->name,
                    'sub_label' => ucfirst(Carbon::create()->month($selectedMonth)->translatedFormat('F')),
                    'status' => $statusData['status'],
                    'payment_method' => $statusData['payment_method'],
                    'has_past_overdue' => in_array($player->id, $pastOverduePlayerIds)
                ]);
            }
        }
        // SCENARIO 3: All Players + All Months - Avoid giant list, force default to Current Month
        else {
             $selectedMonth = date('m');
             foreach ($allPlayers as $player) {
                $statusData = $this->calculateStatus($team->id, $player->id, $selectedYear, $selectedMonth);
                $playerStatus->push([
                    'label' => $player->name,
                    'sub_label' => ucfirst(Carbon::create()->month($selectedMonth)->translatedFormat('F')),
                    'status' => $statusData['status'],
                    'payment_method' => $statusData['payment_method'],
                    'has_past_overdue' => in_array($player->id, $pastOverduePlayerIds)
                ]);
            }
        }

        // 4. Last Update Timestamp
        $lastUpdate = FinancialRecord::where('team_id', $team->id)
            ->latest('updated_at')
            ->value('updated_at'); // Returns string or null

        // Pass pastOverduePlayerIds to view as well, for strictly single-player view usage if needed
        return view('public.team.show', compact('team', 'currentBalance', 'yearIncome', 'yearExpense', 'playerStatus', 'year', 'lastUpdate', 'selectedYear', 'selectedMonth', 'allPlayers', 'selectedPlayerId', 'pastOverduePlayerIds'));
    }

    private function calculateStatus($teamId, $playerId, $year, $month)
    {
        $currentYearActual = date('Y');
        $currentMonthActual = date('m');

        $record = FinancialRecord::where('team_id', $teamId)
            ->where('player_id', $playerId)
            ->where('type', 'income')
            ->where('category', 'mensalidade')
            ->whereYear('due_date', $year)
            ->whereMonth('due_date', $month)
            ->first();

        $isPaid = $record && $record->paid_date;
        $paymentMethod = $record ? $record->payment_method : null;

        $status = 'open';

        if ($isPaid) {
            $status = 'paid';
        } else {
            if ($year < $currentYearActual) {
                $status = 'overdue';
            } elseif ($year == $currentYearActual && $month < $currentMonthActual) {
                $status = 'overdue';
            }
        }

        return ['status' => $status, 'payment_method' => $paymentMethod];
    }
}
