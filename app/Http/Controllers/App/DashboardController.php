<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Budget;
use App\Models\SavingGoal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $totalBalance = Account::query()->sum('current_balance');
        $totalExpense = Transaction::query()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');
        $totalIncome = Transaction::query()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $months = collect(range(5, 0))->map(fn (int $i) => Carbon::now()->subMonths($i)->startOfMonth());
        $labels = $months->map(fn (Carbon $date) => $date->format('M Y'));

        $incomeSeries = $months->map(function (Carbon $date): float {
            return (float) Transaction::query()
                ->where('type', 'income')
                ->whereBetween('transaction_date', [$date, $date->copy()->endOfMonth()])
                ->sum('amount');
        });

        $expenseSeries = $months->map(function (Carbon $date): float {
            return (float) Transaction::query()
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$date, $date->copy()->endOfMonth()])
                ->sum('amount');
        });

        $recentTransactions = Transaction::query()
            ->with(['account', 'category'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $budgets = Budget::query()
            ->with('category')
            ->orderByDesc('month_year')
            ->limit(3)
            ->get();

        $savingGoals = SavingGoal::query()
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('app.dashboard', [
            'totalBalance' => $totalBalance,
            'totalExpense' => $totalExpense,
            'totalIncome' => $totalIncome,
            'labels' => $labels,
            'incomeSeries' => $incomeSeries,
            'expenseSeries' => $expenseSeries,
            'recentTransactions' => $recentTransactions,
            'budgets' => $budgets,
            'savingGoals' => $savingGoals,
        ]);
    }
}
