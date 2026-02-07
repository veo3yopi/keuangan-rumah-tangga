<x-app.layout>
    <x-app.section-header title="Tambah Dompet" subtitle="Tambahkan rekening atau dompet baru." />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.accounts.store') }}">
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
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
