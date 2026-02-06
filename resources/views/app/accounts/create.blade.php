<x-app.layout>
    <div>
        <h1 class="text-2xl font-semibold">Tambah Dompet</h1>
        <p class="text-sm text-slate-500">Tambahkan rekening atau dompet baru.</p>
    </div>
    <form class="mt-4 max-w-xl space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('app.accounts.store') }}">
        @csrf
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Tipe</label>
            <select name="type" class="mt-1 w-full rounded-xl border px-3 py-2">
                <option value="">-</option>
                <option value="bank">Bank</option>
                <option value="cash">Cash</option>
                <option value="e-wallet">E-Wallet</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Saldo Awal</label>
            <input name="current_balance" type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Simpan</button>
    </form>
</x-app.layout>
