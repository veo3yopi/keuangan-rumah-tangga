<x-app.layout>
    <x-app.section-header title="Tambah Kategori" />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.categories.store') }}">
            @csrf
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="mt-1 w-full rounded-md border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Tipe</label>
            <select name="type" class="mt-1 w-full rounded-md border px-3 py-2" required>
                <option value="income">Pemasukan</option>
                <option value="expense">Pengeluaran</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Ikon</label>
            <input name="icon" class="mt-1 w-full rounded-md border px-3 py-2">
        </div>
        <div>
            <label class="text-sm">Warna (HEX)</label>
            <input name="color" class="mt-1 w-full rounded-md border px-3 py-2" placeholder="#10B981">
        </div>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
