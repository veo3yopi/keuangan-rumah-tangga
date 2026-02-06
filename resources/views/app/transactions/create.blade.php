<x-app.layout>
    <div>
        <h1 class="text-2xl font-semibold">Tambah Transaksi</h1>
        <p class="text-sm text-slate-500">Catat pemasukan, pengeluaran, atau transfer.</p>
    </div>
    <form class="mt-4 max-w-2xl space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('app.transactions.store') }}" enctype="multipart/form-data">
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
        <button class="rounded-xl bg-slate-900 px-4 py-2 text-white">Simpan</button>
    </form>
</x-app.layout>
