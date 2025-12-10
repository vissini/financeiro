<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonthlyFeeController extends Controller
{
    public function list(Request $request)
    {
        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(404, 'Time não encontrado.');

        // Handle Year Selection
        $year = $request->input('year', date('Y'));

        // Get all available years for tabs (from DB)
        $years = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'mensalidade')
            ->selectRaw('YEAR(due_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        // Ensure current year is always in the list
        if (!in_array(date('Y'), $years)) {
            array_unshift($years, date('Y'));
        }
        $years = array_unique($years);
        rsort($years);

        // Fetch Records for the selected year
        $query = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'mensalidade')
            ->whereYear('due_date', $year)
            ->with('player');

        // Filter by Month
        if ($request->filled('filter_month')) {
            $query->whereMonth('due_date', $request->filter_month);
        }

        // Filter by Player
        if ($request->filled('filter_player')) {
            $query->where('player_id', $request->filter_player);
        }

        // Filter by Paid Status
        if ($request->filled('filter_paid')) {
            if ($request->filter_paid == 'yes') {
                $query->whereNotNull('paid_date');
            } elseif ($request->filter_paid == 'no') {
                $query->whereNull('paid_date');
            }
        }

        // Filter by Pix
        if ($request->filled('filter_pix')) {
            if ($request->filter_pix == 'yes') {
                $query->where('payment_method', 'pix');
            } elseif ($request->filter_pix == 'no') {
                $query->where(function($q) {
                    $q->where('payment_method', '!=', 'pix')
                      ->orWhereNull('payment_method');
                });
            }
        }

        // Sorting
        $sort = $request->input('sort', 'due_date');
        $direction = $request->input('direction', 'asc');

        // Join players table if sorting by name to allow DB ordering
        if ($sort == 'player_name') {
            $query->join('players', 'financial_records.player_id', '=', 'players.id')
                  ->orderBy('players.name', $direction)
                  ->select('financial_records.*'); // Ensure we keep financial_records structure
        } elseif ($sort == 'paid_status') {
            $query->orderBy('paid_date', $direction);
        } else {
            // Default sort
            $query->orderBy('due_date', 'asc')
                  ->orderBy('player_id', 'asc');
        }

        $records = $query->get();

        // Get players for filter dropdown
        $players = $team->players()->orderBy('name')->get();

        return view('admin.monthly-fees.index', compact('team', 'records', 'year', 'years', 'players', 'sort', 'direction'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'year' => 'required|integer|min:2020|max:2099',
            'statuses' => 'array',
        ]);

        $team = $request->user()->teams()->where('teams.id', $request->team_id)->firstOrFail();

        if (!$team->monthly_fee) {
            return redirect()->back()->withErrors('Configure o valor da mensalidade primeiro.');
        }

        $year = $request->year;
        $statuses = $request->input('statuses', ['active']);
        $players = $team->players()->whereIn('status', $statuses)->get();
        $count = 0;

        foreach ($players as $player) {
            // Check for each month of the selected year
            for ($month = 1; $month <= 12; $month++) {
                $monthStr = str_pad($month, 2, '0', STR_PAD_LEFT);

                $exists = FinancialRecord::where('team_id', $team->id)
                    ->where('player_id', $player->id)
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
                        'due_date' => "{$year}-{$monthStr}-10",
                        'description' => "Mensalidade {$monthStr}/{$year}",
                        'status' => 'pending'
                    ]);
                    $count++;
                }
            }
        }

        return redirect()->back()->with('success', "Geração concluída! {$count} mensalidades geradas para o ano de {$year}.");
    }

    public function update(Request $request, $id)
    {
        $record = FinancialRecord::where('id', $id)
            ->where('team_id', $request->user()->teams()->first()->id)
            ->firstOrFail();

        $data = $request->validate([
            'paid' => 'boolean',
            'pix' => 'boolean',
            'paid_date' => 'nullable|date'
        ]);

        if ($request->has('paid')) {
            if ($data['paid']) {
                $record->paid_date = $data['paid_date'] ?? date('Y-m-d');
            } else {
                $record->paid_date = null;
            }
        }

        if ($request->has('pix')) {
            if ($data['pix']) {
                $record->payment_method = 'pix';
            } else {
                $record->payment_method = 'money'; // Default to money/other if untoggled?
                // Creating a simplified logic: if Pix is unchecked, it becomes null or money.
                // Let's assume null is "undecided/standard"
                if ($record->paid_date && $record->payment_method == 'pix') {
                     $record->payment_method = null;
                }
            }
        }

        // Handle direct date update
        if ($request->has('paid_date') && !$request->has('paid')) {
             $record->paid_date = $data['paid_date'];
        }

        $record->save();

        return response()->json([
            'success' => true,
            'record' => $record,
            'message' => 'Atualizado com sucesso'
        ]);
    }
    public function index(Request $request)
    {
        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(404, 'Time não encontrado.');
        $year = $request->input('year', date('Y'));

        // Get Available Years
        $years = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'mensalidade')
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

        // Get Players: Active OR Have payments in this year
        $players = $team->players()
            ->where(function($q) use ($year) {
                $q->where('status', 'active')
                  ->orWhereHas('financialRecords', function($q2) use ($year) {
                      $q2->where('category', 'mensalidade')
                         ->whereYear('due_date', $year);
                  });
            })
            ->orderBy('name')
            ->get();

        // Get Records for Matrix
        $records = FinancialRecord::where('team_id', $team->id)
            ->where('category', 'mensalidade')
            ->whereYear('due_date', $year)
            ->get();

        // Build Matrix: [player_id][month_int] = record
        $matrix = [];
        $playerTotals = [];
        $grandTotal = ['paid' => 0, 'open' => 0, 'overdue' => 0];

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        foreach ($players as $player) {
            $playerTotals[$player->id] = ['paid' => 0, 'open' => 0, 'overdue' => 0];
        }

        foreach ($records as $record) {
            $month = (int) $record->due_date->format('m');
            $yearRecord = (int) $record->due_date->format('Y');
            $matrix[$record->player_id][$month] = $record;

            if ($record->paid_date) {
                // If paid, it contributes to Paid Total
                $playerTotals[$record->player_id]['paid'] += $record->amount;
                $grandTotal['paid'] += $record->amount;
            } else {
                // If pending, it contributes to Open Total
                $playerTotals[$record->player_id]['open'] += $record->amount;
                $grandTotal['open'] += $record->amount;

                // Overdue Logic: Strictly before current month/year
                $isOverdue = false;
                if ($yearRecord < $currentYear) {
                    $isOverdue = true;
                } elseif ($yearRecord == $currentYear && $month < $currentMonth) {
                    $isOverdue = true;
                }

                if ($isOverdue) {
                     $playerTotals[$record->player_id]['overdue'] += $record->amount;
                     $grandTotal['overdue'] += $record->amount;
                }
            }
        }

        return view('admin.monthly-fees.summary', compact('team', 'players', 'matrix', 'year', 'years', 'playerTotals', 'grandTotal'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'player_id' => 'required|exists:players,id',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
            'amount' => 'required|numeric|min:0', // Validating amount
            'paid' => 'boolean',
            'pix' => 'boolean',
            'paid_date' => 'nullable|date'
        ]);

        $teamId = session('active_team_id');
        $team = $teamId
            ? $request->user()->teams()->find($teamId)
            : $request->user()->teams()->first();

        if (!$team) abort(403);
        $monthStr = str_pad($request->month, 2, '0', STR_PAD_LEFT);
        $dueDate = "{$request->year}-{$monthStr}-10"; // Default due date

        // Find or Create Record
        $record = FinancialRecord::firstOrCreate(
            [
                'team_id' => $team->id,
                'player_id' => $request->player_id,
                'category' => 'mensalidade',
                'type' => 'income',
                // We don't include description in search logic to avoid dupe if desc changes slightly,
                // but checking year/month via additional where is hard in firstOrCreate constraints.
                // However, we added 'description' to the attributes to find.
                // Let's stick to the previous safe assumption or improve search.
                // For now, trusting description is standard.
                'description' => 'Mensalidade ' . $monthStr . '/' . $request->year,
            ],
            [
                'amount' => $request->amount, // Use request amount for creation
                'due_date' => $dueDate,
                'status' => 'pending'
            ]
        );

        // Update amount if changed (and other fields)
        $record->amount = $request->amount;

        // Update Payment Status
        if ($request->has('paid')) {
            if ($request->paid) {
                $record->paid_date = $request->paid_date ?? date('Y-m-d');
            } else {
                $record->paid_date = null;
            }
        }

        if ($request->has('pix')) {
             if ($request->pix) {
                 $record->payment_method = 'pix';
             } else {
                 // If untoggling pix but still paid, default to money/null
                 if ($record->paid_date) {
                     $record->payment_method = 'money';
                 } else {
                     $record->payment_method = null;
                 }
             }
        }

        $record->save();

        return response()->json([
            'success' => true,
            'record' => $record
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $record = FinancialRecord::where('id', $id)
            ->where('team_id', $request->user()->teams()->first()->id)
            ->firstOrFail();

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mensalidade removida com sucesso'
        ]);
    }
}
