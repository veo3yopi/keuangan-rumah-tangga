<x-app.layout>
    <div x-data="{ open: false }">
        <x-app.section-header title="Dompet" subtitle="Kelola sumber uang keluarga.">
            <x-slot:actions>
                <x-app.button class="w-full sm:w-auto" @click="open = true">Tambah Dompet</x-app.button>
            </x-slot:actions>
        </x-app.section-header>

        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tambah Dompet</h2>
                    <button class="text-slate-400" @click="open = false">✕</button>
                </div>
                <form class="mt-4 space-y-4" method="POST" action="{{ route('app.accounts.store') }}">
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
                        <x-app.button variant="secondary" class="w-full sm:w-auto" type="button" @click="open = false">Batal</x-app.button>
                        <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-6 space-y-4">
        <div class="space-y-3 md:hidden">
            @forelse ($accounts as $account)
                <x-app.card>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">{{ $account->name }}</div>
                            <div class="mt-1 text-xs text-slate-400">{{ $account->type ?? 'lainnya' }}</div>
                        </div>
                        <div class="text-right text-sm font-semibold">Rp {{ number_format($account->current_balance, 0, ',', '.') }}</div>
                    </div>
                    <div class="mt-3 flex items-center justify-end gap-3 text-xs">
                        <a class="text-slate-600" href="{{ route('app.accounts.edit', $account) }}">Edit</a>
                        <form method="POST" action="{{ route('app.accounts.destroy', $account) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-rose-600" onclick="return confirm('Hapus dompet ini?')">Hapus</button>
                        </form>
                    </div>
                </x-app.card>
            @empty
                <x-app.card class="text-center text-sm text-slate-500">Belum ada dompet.</x-app.card>
            @endforelse
        </div>
        <x-app.card class="hidden md:block">
            <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-right">Saldo</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">{{ $account->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ $account->type ?? 'lainnya' }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($account->current_balance, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="text-slate-600" href="{{ route('app.accounts.edit', $account) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('app.accounts.destroy', $account) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-2 text-rose-600" onclick="return confirm('Hapus dompet ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-500" colspan="4">Belum ada dompet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </x-app.card>
    </div>
</x-app.layout>
