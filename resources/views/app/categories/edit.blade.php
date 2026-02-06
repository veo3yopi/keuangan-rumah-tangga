<x-app.layout>
    <h1 class="text-2xl font-semibold">Edit Kategori</h1>
    <form class="mt-4 max-w-xl space-y-4 rounded-xl border bg-white p-6" method="POST" action="{{ route('app.categories.update', $category) }}">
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
        <button class="rounded-md bg-slate-900 px-4 py-2 text-white">Update</button>
    </form>
</x-app.layout>
