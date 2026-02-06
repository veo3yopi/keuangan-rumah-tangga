<x-app.layout>
    <div class="flex items-center justify-between" x-data="{ open: false }">
        <div>
            <h1 class="text-2xl font-semibold">Anggaran</h1>
            <p class="text-sm text-slate-500">Atur limit belanja per kategori.</p>
        </div>
        <button class="rounded-xl bg-slate-900 px-3 py-2 text-sm text-white" @click="open = true">Tambah Anggaran</button>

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
                    <div class="flex justify-end gap-2">
                        <button type="button" class="rounded-xl border px-4 py-2 text-sm" @click="open = false">Batal</button>
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-6 rounded-2xl bg-white p-5 shadow-sm">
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
    </div>
</x-app.layout>
