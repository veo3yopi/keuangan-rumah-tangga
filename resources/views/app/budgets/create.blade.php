<x-app.layout>
    <x-app.section-header title="Tambah Anggaran" subtitle="Buat limit belanja bulanan." />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.budgets.store') }}">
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
            <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
