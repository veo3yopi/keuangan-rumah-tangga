<?php

namespace App\Filament\App\Widgets;

use App\Models\Transaction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class CashflowChart extends ChartWidget
{
    protected ?string $heading = 'Arus Kas 6 Bulan Terakhir';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $i) => Carbon::now()->subMonths($i)->startOfMonth());
        $labels = $months->map(fn (Carbon $date) => $date->format('M Y'))->all();

        $income = $months->map(function (Carbon $date): float {
            return (float) Transaction::query()
                ->where('type', 'income')
                ->whereBetween('transaction_date', [$date, $date->copy()->endOfMonth()])
                ->sum('amount');
        })->all();

        $expense = $months->map(function (Carbon $date): float {
            return (float) Transaction::query()
                ->where('type', 'expense')
                ->whereBetween('transaction_date', [$date, $date->copy()->endOfMonth()])
                ->sum('amount');
        })->all();

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $income,
                    'borderColor' => '#10B981',
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $expense,
                    'borderColor' => '#EF4444',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
