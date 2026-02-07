<x-app.layout>
    <x-app.section-header title="Edit Anggaran" subtitle="Perbarui limit kategori." />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.budgets.update', $budget) }}">
            @csrf
            @method('PUT')
        <div>
            <label class="text-sm">Kategori</label>
            <select name="category_id" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($budget->category_id === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm">Limit Bulanan</label>
            <input name="amount_limit" type="number" step="0.01" value="{{ $budget->amount_limit }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Bulan</label>
            <input name="month_year" type="date" value="{{ $budget->month_year->format('Y-m-d') }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Update</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
