<x-app.layout>
    <x-app.section-header title="Edit Dompet" subtitle="Perbarui informasi dompet." />
    <x-app.card class="mt-4" padding="p-6">
        <form class="space-y-4" method="POST" action="{{ route('app.accounts.update', $account) }}">
            @csrf
            @method('PUT')
        <div>
            <label class="text-sm">Nama</label>
            <input name="name" value="{{ $account->name }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div>
            <label class="text-sm">Tipe</label>
            <select name="type" class="mt-1 w-full rounded-xl border px-3 py-2">
                <option value="">-</option>
                <option value="bank" @selected($account->type === 'bank')>Bank</option>
                <option value="cash" @selected($account->type === 'cash')>Cash</option>
                <option value="e-wallet" @selected($account->type === 'e-wallet')>E-Wallet</option>
            </select>
        </div>
        <div>
            <label class="text-sm">Saldo</label>
            <input name="current_balance" type="number" step="0.01" value="{{ $account->current_balance }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
        </div>
        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <x-app.button class="w-full sm:w-auto">Update</x-app.button>
        </div>
        </form>
    </x-app.card>
</x-app.layout>
