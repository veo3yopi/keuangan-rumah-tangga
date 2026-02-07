<x-app.layout>
    <div x-data="{ open: false }">
        <x-app.section-header title="Anggaran" subtitle="Atur limit belanja per kategori.">
            <x-slot:actions>
                <x-app.button class="w-full sm:w-auto" @click="open = true">Tambah Anggaran</x-app.button>
            </x-slot:actions>
        </x-app.section-header>

        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tambah Anggaran</h2>
                    <button class="text-slate-400" @click="open = false">✕</button>
                </div>
                <form class="mt-4 space-y-4" method="POST" action="{{ route('app.budgets.store') }}">
                    @csrf
                    <div>
                        <label class="text-sm">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Limit Bulanan</label>
                        <input name="amount_limit" type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                    </div>
                    <div>
                        <label class="text-sm">Bulan</label>
                        <input name="month_year" type="date" value="{{ now()->startOfMonth()->format('Y-m-d') }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                    </div>
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-app.button variant="secondary" class="w-full sm:w-auto" type="button" @click="open = false">Batal</x-app.button>
                        <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-6 space-y-4">
        <div class="space-y-3 md:hidden">
            @forelse ($budgets as $budget)
                <x-app.card>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">{{ $budget->category?->name }}</div>
                            <div class="mt-1 text-xs text-slate-400">{{ $budget->month_year->format('M Y') }}</div>
                        </div>
                        <div class="text-right text-sm font-semibold">Rp {{ number_format($budget->amount_limit, 0, ',', '.') }}</div>
                    </div>
                    <div class="mt-3 flex items-center justify-end gap-3 text-xs">
                        <a class="text-slate-600" href="{{ route('app.budgets.edit', $budget) }}">Edit</a>
                        <form method="POST" action="{{ route('app.budgets.destroy', $budget) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-rose-600" onclick="return confirm('Hapus anggaran ini?')">Hapus</button>
                        </form>
                    </div>
                </x-app.card>
            @empty
                <x-app.card class="text-center text-sm text-slate-500">Belum ada anggaran.</x-app.card>
            @endforelse
        </div>
        <x-app.card class="hidden md:block">
            <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Limit</th>
                        <th class="px-4 py-3">Bulan</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($budgets as $budget)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">{{ $budget->category?->name }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($budget->amount_limit, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ $budget->month_year->format('M Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="text-slate-600" href="{{ route('app.budgets.edit', $budget) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('app.budgets.destroy', $budget) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-2 text-rose-600" onclick="return confirm('Hapus anggaran ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-500" colspan="4">Belum ada anggaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </x-app.card>
    </div>
</x-app.layout>
