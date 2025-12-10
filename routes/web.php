<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PlayerController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Public\TeamTransparencyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/time/{slug}', [App\Http\Controllers\PublicTeamController::class, 'show'])->name('public.team.show');

// Public Routes
Route::get('/t/{token}', [TeamTransparencyController::class, 'show'])->name('public.team.transparency.show');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/close-year', [App\Http\Controllers\Admin\DashboardController::class, 'closeYear'])->name('dashboard.close-year');

        Route::resource('players', PlayerController::class);
        Route::resource('finance', App\Http\Controllers\Admin\FinancialController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('finance/settings', [App\Http\Controllers\Admin\FinancialController::class, 'updateSettings'])->name('finance.settings');
        // Route::post('finance/generate', [App\Http\Controllers\Admin\FinancialController::class, 'generateMonthlyFees'])->name('finance.generate'); // Moved to new controller

        // Monthly Fees
        Route::prefix('monthly-fees')->name('monthly-fees.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'index'])->name('index'); // Index is now Summary
            Route::get('/list', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'list'])->name('list'); // List is the old index
            Route::post('/pay', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'pay'])->name('pay');
            Route::post('/generate', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'generate'])->name('generate');
            Route::put('/{id}', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'update'])->name('update');
            Route::delete('/{id}', [App\Http\Controllers\Admin\MonthlyFeeController::class, 'destroy'])->name('destroy');
        });
        // Teams Management
        Route::resource('teams', App\Http\Controllers\Admin\TeamController::class);
        Route::post('teams/share-token/{team}', [App\Http\Controllers\Admin\TeamController::class, 'updateShareToken'])->name('teams.update-share-token');
        Route::get('teams/switch/{id}', [App\Http\Controllers\Admin\TeamController::class, 'switch'])->name('teams.switch');
    });
});

require __DIR__.'/auth.php';
