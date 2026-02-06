<x-app.layout>
    <div>
        <h1 class="text-2xl font-semibold">Tambah Target Tabungan</h1>
        <p class="text-sm text-slate-500">Buat tujuan tabungan baru.</p>
    </div>
    <form class="mt-4 max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('app.saving-goals.store') }}">
        @csrf
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Target</label>
            <input name="target_amount" type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Terkumpul</label>
            <input name="current_amount" type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" value="0">
        </div>
        <div>
            <label class="text-sm">Target Tanggal</label>
            <input name="target_date" type="date" class="mt-1 w-full rounded-xl border px-3 py-2">
        </div>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Simpan</button>
    </form>
</x-app.layout>
