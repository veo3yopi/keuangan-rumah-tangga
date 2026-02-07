<x-app.layout>
    <x-app.section-header title="Edit Kategori" />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.categories.update', $category) }}">
            @csrf
            @method('PUT')
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" value="{{ $category->name }}" class="mt-1 w-full rounded-md border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Tipe</label>
            <select name="type" class="mt-1 w-full rounded-md border px-3 py-2" required>
                <option value="income" @selected($category->type === 'income')>Pemasukan</option>
                <option value="expense" @selected($category->type === 'expense')>Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Ikon</label>
            <input name="icon" value="{{ $category->icon }}" class="mt-1 w-full rounded-md border px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Warna (HEX)</label>
            <input name="color" value="{{ $category->color }}" class="mt-1 w-full rounded-md border px-3 py-2">
        </div>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Update</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
