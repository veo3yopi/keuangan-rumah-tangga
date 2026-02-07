<x-app.layout>
    <div class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <div class="space-y-6">
            <x-app.card class="rounded-3xl">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Saldo Gabungan</div>
                        <div class="mt-2 text-3xl font-semibold">Rp {{ number_format($totalBalance, 0, ',', '.') }}</div>
                        <div class="mt-1 text-xs text-slate-500">Ringkasan semua dompet keluarga.</div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">Pemasukan</span>
                        <span class="rounded-full bg-rose-100 px-2 py-1 text-rose-700">Pengeluaran</span>
                    </div>
                </div>
                <div class="mt-4 rounded-2xl bg-slate-50 p-2">
                    <div class="aspect-[16/9] w-full">
                        <canvas id="cashflow-chart"></canvas>
                    </div>
                </div>
            </x-app.card>

            <div class="flex gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-3 md:overflow-visible">
                <x-app.card class="min-w-[220px] flex-1">
                    <div class="text-xs text-slate-400">Pengeluaran bulan ini</div>
                    <div class="mt-2 text-xl font-semibold">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
                    <div class="mt-2 text-xs text-rose-600">Fokus pengeluaran prioritas.</div>
                </x-app.card>
                <x-app.card class="min-w-[220px] flex-1">
                    <div class="text-xs text-slate-400">Pemasukan bulan ini</div>
                    <div class="mt-2 text-xl font-semibold">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                    <div class="mt-2 text-xs text-emerald-600">Selalu catat semua pemasukan.</div>
                </x-app.card>
                <x-app.card class="min-w-[220px] flex-1">
                    <div class="text-xs text-slate-400">Sisa saldo</div>
                    <div class="mt-2 text-xl font-semibold">Rp {{ number_format($totalBalance - $totalExpense, 0, ',', '.') }}</div>
                    <div class="mt-2 text-xs text-slate-500">Periksa kecukupan kas.</div>
                </x-app.card>
            </div>

            <x-app.card class="rounded-3xl">
                <div class="mb-4 flex items-center justify-between">
                    <div class="text-sm font-semibold">Anggaran bulan ini</div>
                    <a class="text-xs text-emerald-700" href="{{ route('app.budgets.index') }}">Kelola anggaran</a>
                </div>
                <div class="space-y-3">
                    @forelse ($budgets as $budget)
                        @php
                            $spent = $budgetUsage[$budget->id] ?? 0;
                            $percent = $budget->amount_limit > 0 ? min(100, ($spent / $budget->amount_limit) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $budget->category?->name }}</span>
                                <span>Rp {{ number_format($spent, 0, ',', '.') }} / Rp {{ number_format($budget->amount_limit, 0, ',', '.') }}</span>
                            </div>
                            <div class="mt-2 h-2 w-full rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-slate-400">Belum ada anggaran.</div>
                    @endforelse
                </div>
            </x-app.card>
        </div>

        <div class="space-y-6">
            <x-app.card class="rounded-3xl">
                <div class="mb-4 flex items-center justify-between">
                    <div class="text-sm font-semibold">Saving Goals</div>
                    <a class="text-xs text-emerald-700" href="{{ route('app.saving-goals.index') }}">Kelola</a>
                </div>
                <div class="space-y-4">
                    @forelse ($savingGoals as $goal)
                        @php
                            $percent = $goal->target_amount > 0 ? min(100, ($goal->current_amount / $goal->target_amount) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span>{{ $goal->name }}</span>
                                <span class="text-xs text-slate-500">{{ number_format($percent, 0) }}%</span>
                            </div>
                            <div class="mt-2 h-2 rounded-full bg-slate-100">
                                <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-slate-400">Belum ada target tabungan.</div>
                    @endforelse
                </div>
            </x-app.card>

            <x-app.card class="rounded-3xl">
                <div class="mb-4 flex items-center justify-between">
                    <div class="text-sm font-semibold">Transaksi terbaru</div>
                    <a class="text-xs text-emerald-700" href="{{ route('app.transactions.index') }}">Lihat semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentTransactions as $trx)
                        <div class="flex items-center justify-between rounded-2xl border bg-slate-50 px-3 py-2">
                            <div>
                                <div class="text-sm font-semibold">{{ $trx->category?->name ?? 'Tanpa kategori' }}</div>
                                <div class="text-xs text-slate-400">{{ $trx->transaction_date->format('d M Y') }}</div>
                            </div>
                            <div class="text-sm font-semibold {{ $trx->type === 'expense' ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ $trx->type === 'expense' ? '-' : '+' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-slate-400">Belum ada transaksi.</div>
                    @endforelse
                </div>
            </x-app.card>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('cashflow-chart');
        const labels = @json($labels->values());
        const income = @json($incomeSeries->values());
        const expense = @json($expenseSeries->values());

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: income,
                        backgroundColor: 'rgba(16,185,129,0.7)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expense,
                        backgroundColor: 'rgba(239,68,68,0.6)',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    </script>
</x-app.layout>
