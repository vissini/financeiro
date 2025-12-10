<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function index(Request $request)
    {
        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) {
             // Fallback or force selection
             $team = $request->user()->teams()->first();
        }

        if (!$team) abort(403);

        // Base query
        $query = $team->financialRecords()->where('category', '!=', 'mensalidade')->with('player');

        // Filters
        if ($request->filled('year')) {
            $query->whereYear('due_date', $request->year);
        }

        if ($request->filled('month')) {
             $query->whereMonth('due_date', $request->month);
        }

        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->whereNotNull('paid_date');
            } elseif ($request->status === 'pending') {
                $query->whereNull('paid_date');
            }
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Calculate Totals for Transactions (Lançamentos)
        $totalsQuery = clone $query;
        // Optimization: Don't get all records, just sum directly via DB
        // But the previous code used get() then sum() which is fine for small datasets but inefficient.
        // Let's keep consistency with existing logic or improve?
        // Existing logic: $recordsForTotals->where(...)->sum().
        // I'll stick to DB sums for the new logic to be cleaner.

        $totalIncome = $totalsQuery->clone()->where('type', 'income')->sum('amount');
        $totalExpense = $totalsQuery->clone()->where('type', 'expense')->sum('amount');
        $transactionsBalance = $totalIncome - $totalExpense;

        // Calculate Totals for Monthly Fees (Mensalidades)
        // We need a separate query that mirrors the filters but allows/forces category='mensalidade'
        $monthlyQuery = $team->financialRecords()->where('category', 'mensalidade');

        // Apply same filters
        if ($request->filled('year')) {
            $monthlyQuery->whereYear('due_date', $request->year);
        }
        if ($request->filled('month')) {
            $monthlyQuery->whereMonth('due_date', $request->month);
        }
        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $monthlyQuery->whereNotNull('paid_date');
            } elseif ($request->status === 'pending') {
                $monthlyQuery->whereNull('paid_date');
            }
        }
        // If 'type' is filtered:
        // If type=expense, monthly fees (which are income) should be 0 or excluded.
        // If type=income, they are included.
        if ($request->filled('type')) {
            if ($request->type === 'expense') {
                // Monthly fees are income, so if looking for expenses, result is 0 records
                $monthlyQuery->where('id', -1);
            }
        }

        $totalMonthlyFees = $monthlyQuery->sum('amount');

        // Grand Total (Saldo Geral)
        // Transactions Balance + Monthly Fees Balance
        // Note: Monthly fees are effectively "Income".
        $grandTotal = $transactionsBalance + $totalMonthlyFees;

        $records = $query->orderByDesc('due_date')->paginate(50);

        // Get available years for filter
        $availableYears = $team->financialRecords()
            ->selectRaw('YEAR(due_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('admin.finance.index', compact(
            'team', 'records',
            'totalIncome', 'totalExpense', 'transactionsBalance',
            'totalMonthlyFees', 'grandTotal',
            'availableYears'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date',
            'payment_method' => 'nullable|string',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if (!$request->user()->teams()->where('teams.id', $validated['team_id'])->exists()) {
             abort(403);
        }

        FinancialRecord::create($validated);

        return redirect()->back()->with('success', 'Lançamento registrado com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date',
            'paid_date' => 'nullable|date',
            'payment_method' => 'nullable|string',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'player_id' => 'nullable|exists:players,id',
        ]);

        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(403);

        $record = $team->financialRecords()->where('id', $id)->firstOrFail();

        // Handle paid status logic from checkbox if present (though usually update sends direct dates)
        if ($request->has('is_paid')) {
            if ($request->is_paid && !$validated['paid_date']) {
                $validated['paid_date'] = date('Y-m-d');
            } elseif (!$request->is_paid) {
                $validated['paid_date'] = null;
            }
        }

        $record->update($validated);

        return redirect()->back()->with('success', 'Lançamento atualizado com sucesso!');
    }
    public function updateSettings(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'monthly_fee' => 'required|numeric|min:0',
        ]);

        $team = $request->user()->teams()->where('teams.id', $request->team_id)->firstOrFail();
        $team->update(['monthly_fee' => $request->monthly_fee]);

        return redirect()->back()->with('success', 'Configurações atualizadas!');
    }

    public function generateMonthlyFees(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'month' => 'required|date_format:Y-m', // e.g. 2025-12
        ]);

        $team = $request->user()->teams()->where('teams.id', $request->team_id)->firstOrFail();

        if (!$team->monthly_fee) {
            return redirect()->back()->withErrors('Configure o valor da mensalidade primeiro.');
        }

        $year = substr($request->month, 0, 4);
        $month = substr($request->month, 5, 2);

        // Competence date (e.g. 2025-12-01)
        $dueDate = "{$request->month}-10"; // Default due date 10th

        $players = $team->players()->where('status', 'active')->get();
        $count = 0;

        foreach ($players as $player) {
            // Check if fee exists for this period
             $exists = FinancialRecord::where('team_id', $team->id)
                ->where('player_id', $player->id)
                ->where('type', 'income')
                ->where('category', 'mensalidade')
                ->whereYear('due_date', $year)
                ->whereMonth('due_date', $month)
                ->exists();

            if (!$exists) {
                FinancialRecord::create([
                     'team_id' => $team->id,
                     'player_id' => $player->id,
                     'type' => 'income',
                     'category' => 'mensalidade',
                     'amount' => $team->monthly_fee,
                     'due_date' => $dueDate,
                     'description' => 'Mensalidade ' . $month . '/' . $year,
                     'status' => 'pending' // Just convention, paid_date null is pending
                ]);
                $count++;
            }
        }

        return redirect()->back()->with('success', "Geração concluída! {$count} mensalidades geradas.");
    }
    public function destroy(Request $request, $id)
    {
        $team = $request->user()->teams()->first();
        if (!$team) abort(403);

        $record = $team->financialRecords()->where('id', $id)->firstOrFail();
        $record->delete();

        return redirect()->back()->with('success', 'Movimentação removida com sucesso!');
    }
}
