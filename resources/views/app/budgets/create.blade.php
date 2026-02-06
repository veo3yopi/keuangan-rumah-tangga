<x-app.layout>
    <div>
        <h1 class="text-2xl font-semibold">Tambah Anggaran</h1>
        <p class="text-sm text-slate-500">Buat limit belanja bulanan.</p>
    </div>
    <form class="mt-4 max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('app.budgets.store') }}">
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
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Simpan</button>
    </form>
</x-app.layout>
