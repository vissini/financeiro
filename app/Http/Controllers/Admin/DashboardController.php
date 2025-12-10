<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(403);

        $year = $request->input('year', date('Y'));

        // Available years (for filter)
        $years = FinancialRecord::where('team_id', $team->id)
            ->selectRaw('YEAR(due_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (!in_array(date('Y'), $years)) {
            array_unshift($years, date('Y'));
        }
        $years = array_unique($years);
        rsort($years);

        // --- Metrics ---

        // 1. Current Balance (Total of ALL time)
        // Income - Expenses
        // IMPORTANT: Exclude "Fechamento Anual" records to avoid double counting history.
        // These records are only for "Yearly" context.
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

        // 2. Year Balance (Selected Year)
        // Income - Expenses for the specific year
        // Here we DO include "Fechamento Anual" (Carry over) so the year starts with correct cash.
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

        $yearBalance = $yearIncome - $yearExpense;

        // 3. Overdue Income (Em Atraso)
        // Income, Unpaid, Due Date < Today, belongs to selected Year
        $overdueIncome = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'income')
            ->whereYear('due_date', $year)
            ->where('due_date', '<', now())
            ->whereNull('paid_date')
            ->sum('amount');

        // 4. Total Spent in Year (Despesas do Ano)
        // Already calculated as $yearExpense. We will pass it explicitly.

        // 5. Expenses by Category (for Chart)
        $expensesByCategory = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'expense')
            ->whereYear('due_date', $year)
            ->whereNotNull('paid_date') // Only realized expenses? usually yes.
            ->select('category', DB::raw('sum(amount) as total'))
            ->groupBy('category')
            ->pluck('total', 'category');

        // Check if year is closed
        $nextYear = $year + 1;
        $closingRecord = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'Fechamento Anual')
            ->where('description', 'LIKE', "%(Fechamento {$year})%")
            ->whereYear('due_date', $nextYear)
            ->first();

        return view('admin.dashboard', compact(
            'team',
            'year',
            'years',
            'currentBalance',
            'yearBalance',
            'overdueIncome',
            'yearExpense',
            'expensesByCategory',
            'closingRecord'
        ));
    }

    public function closeYear(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
        ]);

        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(403);

        $year = $request->year;
        $nextYear = $year + 1;

        // Calculate Final Balance for the Year
        // We consider realized (paid) amounts.
        $totalIncome = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'income')
            ->whereYear('due_date', $year)
            ->whereNotNull('paid_date')
            ->sum('amount');

        $totalExpense = FinancialRecord::where('team_id', $team->id)
            ->where('type', 'expense')
            ->whereYear('due_date', $year)
            ->whereNotNull('paid_date')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // Check if record already exists
        $record = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'Fechamento Anual')
            ->where('description', 'LIKE', "%(Fechamento {$year})%")
            ->whereYear('due_date', $nextYear)
            ->first();

        if ($record) {
            // Update
            $record->amount = abs($balance);
            $record->type = $balance >= 0 ? 'income' : 'expense';
            $record->paid_date = now(); // Ensure it remains paid
            $record->save();
        } else {
            // Create
            FinancialRecord::create([
                'team_id' => $team->id,
                'player_id' => null,
                'category' => 'Fechamento Anual',
                'description' => "Saldo Inicial (Fechamento {$year})",
                'type' => $balance >= 0 ? 'income' : 'expense',
                'amount' => abs($balance),
                'due_date' => "{$nextYear}-01-01",
                'paid_date' => now(), // It's a carried over balance, so it's "realized" immediately
                'payment_method' => 'system',
            ]);
        }

        return redirect()->back()->with('success', "Fechamento do ano {$year} realizado com sucesso! Saldo transportado para {$nextYear}.");
    }
}
