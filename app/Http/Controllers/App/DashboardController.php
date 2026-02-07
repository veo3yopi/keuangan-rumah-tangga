<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Budget;
use App\Models\SavingGoal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $totalBalance = Account::query()->sum('current_balance');
        $totalExpense = Transaction::query()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');
        $totalIncome = Transaction::query()
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $months = collect(range(5, 0))->map(fn (int $i) => $now->copy()->subMonths($i)->startOfMonth());
        $labels = $months->map(fn (Carbon $date) => $date->format('M Y'));

        $series = $this->buildMonthlySeries($months);
        $incomeSeries = $series['income'];
        $expenseSeries = $series['expense'];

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

        $budgetUsage = $this->buildBudgetUsage($budgets);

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
            'budgetUsage' => $budgetUsage,
            'savingGoals' => $savingGoals,
        ]);
    }

    private function buildMonthlySeries(Collection $months): array
    {
        $start = $months->first()->copy()->startOfMonth();
        $end = $months->last()->copy()->endOfMonth();

        $rows = Transaction::query()
            ->select([
                DB::raw("DATE_TRUNC('month', transaction_date) as month"),
                'type',
                DB::raw('SUM(amount) as total'),
            ])
            ->whereBetween('transaction_date', [$start, $end])
            ->whereIn('type', ['income', 'expense'])
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get()
            ->groupBy('type')
            ->map(function ($items) {
                return $items->keyBy(fn ($row) => Carbon::parse($row->month)->format('Y-m'));
            });

        $income = $months->map(function (Carbon $date) use ($rows) {
            $key = $date->format('Y-m');
            return (float) ($rows->get('income')[$key]->total ?? 0);
        });

        $expense = $months->map(function (Carbon $date) use ($rows) {
            $key = $date->format('Y-m');
            return (float) ($rows->get('expense')[$key]->total ?? 0);
        });

        return [
            'income' => $income,
            'expense' => $expense,
        ];
    }

    private function buildBudgetUsage($budgets): array
    {
        if ($budgets->isEmpty()) {
            return [];
        }

        $budgetIds = $budgets->pluck('id');
        $categoryIds = $budgets->pluck('category_id');

        $rows = Transaction::query()
            ->select([
                'category_id',
                DB::raw("DATE_TRUNC('month', transaction_date) as month"),
                DB::raw('SUM(amount) as total'),
            ])
            ->where('type', 'expense')
            ->whereIn('category_id', $categoryIds)
            ->groupBy('category_id', 'month')
            ->get();

        $usage = [];
        foreach ($budgets as $budget) {
            $monthKey = $budget->month_year->format('Y-m');
            $spent = (float) $rows
                ->first(fn ($row) =>
                    $row->category_id === $budget->category_id
                    && Carbon::parse($row->month)->format('Y-m') === $monthKey
                )?->total;

            $usage[$budget->id] = $spent ?: 0.0;
        }

        return $usage;
    }
}
