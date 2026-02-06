<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\App\AccountController;
use App\Http\Controllers\App\BudgetController;
use App\Http\Controllers\App\CategoryController;
use App\Http\Controllers\App\DashboardController;
use App\Http\Controllers\App\SavingGoalController;
use App\Http\Controllers\App\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('app.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'ensure.household'])->prefix('app')->name('app.')->group(function () {
    Route::get('/', fn () => redirect()->route('app.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('accounts', AccountController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('transactions', TransactionController::class)->except(['show']);
    Route::resource('budgets', BudgetController::class)->except(['show']);
    Route::resource('saving-goals', SavingGoalController::class)->except(['show']);
});

require __DIR__.'/auth.php';
