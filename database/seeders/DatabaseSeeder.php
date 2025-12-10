<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a Test Team
        $team = Team::create([
            'name' => 'Futebol Clube Tabajara',
            'slug' => 'tabajara',
        ]);

        // 2. Create the Admin User
        $user = User::create([
            'name' => 'Diego Admin',
            'email' => 'diego@example.com',
            'password' => Hash::make('password'),
        ]);

        // 3. Attach User to Team as Admin
        $user->teams()->attach($team->id, ['role' => 'admin']);

        // 4. Create some test players
        \App\Models\Player::create([
            'team_id' => $team->id,
            'name' => 'Neymar Jr',
            'status' => 'injured',
            'start_date' => now()->subYears(2),
        ]);

        \App\Models\Player::create([
            'team_id' => $team->id,
            'name' => 'Ronaldo Fenômeno',
            'status' => 'inactive',
            'start_date' => now()->subYears(10),
        ]);

        \App\Models\Player::create([
            'team_id' => $team->id,
            'name' => 'Diego',
            'status' => 'active',
            'phone' => '11999999999',
            'start_date' => now()->subMonths(1),
        ]);

        // 5. Create some financial records (Sample)
        \App\Models\FinancialRecord::create([
            'team_id' => $team->id,
            'type' => 'expense',
            'category' => 'campo',
            'amount' => 250.00,
            'due_date' => now()->subDays(5),
            'paid_date' => now()->subDays(5),
            'description' => 'Aluguel do Campo',
            'notes' => 'Pago via Pix'
        ]);

        \App\Models\FinancialRecord::create([
            'team_id' => $team->id,
            'player_id' => 3, // Diego
            'type' => 'income',
            'category' => 'mensalidade',
            'amount' => 50.00,
            'due_date' => now(),
            'description' => 'Mensalidade Dezembro',
        ]);
    }
}
