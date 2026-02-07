<div>
        <x-app.section-header title="Transaksi" subtitle="Pantau pemasukan, pengeluaran, dan transfer.">
            <x-slot:actions>
                <x-app.button class="w-full sm:w-auto" wire:click="$set('open', true)">Tambah Transaksi</x-app.button>
            </x-slot:actions>
        </x-app.section-header>

        @if ($open)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" wire:click.self="$set('open', false)">
                <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-lg" wire:keydown.escape.window="$set('open', false)">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold">Tambah Transaksi</h2>
                        <button class="text-slate-400" wire:click="$set('open', false)">✕</button>
                    </div>
                    <form class="mt-4 space-y-4" wire:submit.prevent="save">
                        <div>
                            <label class="text-sm">Dompet</label>
                            <select class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="account_id" required>
                                <option value="">Pilih dompet</option>
                                @foreach ($this->accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                                @endforeach
                            </select>
                            @error('account_id') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Tipe</label>
                            <select class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="type" required>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            @error('type') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Kategori</label>
                            <select class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="category_id">
                                <option value="">-</option>
                                @foreach ($this->categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Jumlah</label>
                            <input type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="amount" required>
                            @error('amount') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Tanggal</label>
                            <input type="date" class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="transaction_date" required>
                            @error('transaction_date') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Catatan</label>
                            <textarea class="mt-1 w-full rounded-xl border px-3 py-2" rows="3" wire:model="description"></textarea>
                            @error('description') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Foto Struk</label>
                            <input type="file" accept="image/*" class="mt-1 w-full rounded-xl border px-3 py-2" wire:model="receipt">
                            @error('receipt') <div class="mt-1 text-xs text-rose-600">{{ $message }}</div> @enderror
                            <div class="mt-1 text-xs text-slate-400" wire:loading wire:target="receipt">Mengupload...</div>
                        </div>
                        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <x-app.button variant="secondary" class="w-full sm:w-auto" type="button" wire:click="$set('open', false)">Batal</x-app.button>
                            <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="mt-6 space-y-4">
            <div class="space-y-3 md:hidden">
                @forelse ($this->transactions as $transaction)
                    <x-app.card>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold">{{ $transaction->category?->name ?? 'Tanpa kategori' }}</div>
                                <div class="mt-1 text-xs text-slate-400">{{ $transaction->transaction_date->format('d M Y') }} · {{ $transaction->account?->name }}</div>
                                <div class="mt-1 text-xs text-slate-500">{{ $transaction->type }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-semibold {{ $transaction->type === 'expense' ? 'text-rose-600' : 'text-emerald-600' }}">
                                    {{ $transaction->type === 'expense' ? '-' : '+' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </div>
                                @php $receiptUrl = $transaction->getFirstMediaUrl('receipt'); @endphp
                                @if ($receiptUrl)
                                    <a class="mt-2 inline-block text-xs text-emerald-700" href="{{ $receiptUrl }}" target="_blank">Lihat struk</a>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-3 text-xs">
                            <a class="text-slate-600" href="{{ route('app.transactions.edit', $transaction) }}">Edit</a>
                            <button class="text-rose-600" wire:click="delete('{{ $transaction->id }}')" onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                        </div>
                    </x-app.card>
                @empty
                    <x-app.card class="text-center text-sm text-slate-500">Belum ada transaksi.</x-app.card>
                @endforelse
                @if ($this->transactions->hasPages())
                    <x-app.card padding="p-3">
                        {{ $this->transactions->links() }}
                    </x-app.card>
                @endif
            </div>
            <x-app.card class="hidden md:block">
                <div class="overflow-x-auto rounded-xl border">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-left text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Dompet</th>
                                <th class="px-4 py-3 text-right">Jumlah</th>
                                <th class="px-4 py-3">Struk</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($this->transactions as $transaction)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium">{{ $transaction->category?->name ?? 'Tanpa kategori' }}</div>
                                        <div class="text-xs text-slate-400">{{ $transaction->type }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $transaction->account?->name }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <span class="{{ $transaction->type === 'expense' ? 'text-rose-600' : 'text-emerald-600' }} font-semibold">
                                            {{ $transaction->type === 'expense' ? '-' : '+' }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php $receiptUrl = $transaction->getFirstMediaUrl('receipt'); @endphp
                                        @if ($receiptUrl)
                                            <a class="text-emerald-700" href="{{ $receiptUrl }}" target="_blank">Lihat</a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a class="text-slate-600" href="{{ route('app.transactions.edit', $transaction) }}">Edit</a>
                                        <button class="ml-2 text-rose-600" wire:click="delete('{{ $transaction->id }}')" onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="px-4 py-6 text-center text-slate-500" colspan="6">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($this->transactions->hasPages())
                    <div class="mt-4">
                        {{ $this->transactions->links() }}
                    </div>
                @endif
            </x-app.card>
        </div>
        </div>
</div>
