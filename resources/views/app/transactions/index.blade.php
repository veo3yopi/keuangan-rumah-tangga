<x-app.layout>
    <div class="flex items-center justify-between" x-data="{ open: false }">
        <div>
            <h1 class="text-2xl font-semibold">Transaksi</h1>
            <p class="text-sm text-slate-500">Pantau pemasukan, pengeluaran, dan transfer.</p>
        </div>
        <button class="rounded-xl bg-slate-900 px-3 py-2 text-sm text-white" @click="open = true">Tambah Transaksi</button>

        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div class="w-full max-w-2xl rounded-2xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tambah Transaksi</h2>
                    <button class="text-slate-400" @click="open = false">✕</button>
                </div>
                <form class="mt-4 space-y-4" method="POST" action="{{ route('app.transactions.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="text-sm">Dompet</label>
                        <select name="account_id" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                            @foreach ($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Tipe</label>
                        <select name="type" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Kategori</label>
                        <select name="category_id" class="mt-1 w-full rounded-xl border px-3 py-2">
                            <option value="">-</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Jumlah</label>
                        <input name="amount" type="number" step="0.01" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                    </div>
                    <div>
                        <label class="text-sm">Tanggal</label>
                        <input name="transaction_date" type="date" value="{{ now()->format('Y-m-d') }}" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                    </div>
                    <div>
                        <label class="text-sm">Catatan</label>
                        <textarea name="description" class="mt-1 w-full rounded-xl border px-3 py-2" rows="3"></textarea>
                    </div>
                    <div>
                        <label class="text-sm">Foto Struk</label>
                        <input name="receipt" type="file" accept="image/*" class="mt-1 w-full rounded-xl border px-3 py-2">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="rounded-xl border px-4 py-2 text-sm" @click="open = false">Batal</button>
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-6 rounded-2xl bg-white p-5 shadow-sm">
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
                    @forelse ($transactions as $transaction)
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
                                <form class="inline" method="POST" action="{{ route('app.transactions.destroy', $transaction) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ml-2 text-rose-600" onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-500" colspan="6">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app.layout>
