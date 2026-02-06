<x-app.layout>
    <div class="flex items-center justify-between" x-data="{ open: false }">
        <div>
            <h1 class="text-2xl font-semibold">Target Tabungan</h1>
            <p class="text-sm text-slate-500">Pantau progres impian keluarga.</p>
        </div>
        <button class="rounded-xl bg-slate-900 px-3 py-2 text-sm text-white" @click="open = true">Tambah Target</button>

        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tambah Target Tabungan</h2>
                    <button class="text-slate-400" @click="open = false">✕</button>
                </div>
                <form class="mt-4 space-y-4" method="POST" action="{{ route('app.saving-goals.store') }}">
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
                        <input name="current_amount" type="number" step="0.01" value="0" class="mt-1 w-full rounded-xl border px-3 py-2">
                    </div>
                    <div>
                        <label class="text-sm">Target Tanggal</label>
                        <input name="target_date" type="date" class="mt-1 w-full rounded-xl border px-3 py-2">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="rounded-xl border px-4 py-2 text-sm" @click="open = false">Batal</button>
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($savingGoals as $goal)
            @php
                $percent = $goal->target_amount > 0 ? min(100, ($goal->current_amount / $goal->target_amount) * 100) : 0;
            @endphp
            <div class="rounded-2xl bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold">{{ $goal->name }}</div>
                        <div class="text-xs text-slate-400">Target {{ $goal->target_date?->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="text-xs text-emerald-700">{{ number_format($percent, 0) }}%</div>
                </div>
                <div class="mt-3 h-2 rounded-full bg-slate-100">
                    <div class="h-2 rounded-full bg-emerald-500" style="width: {{ $percent }}%"></div>
                </div>
                <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                    <span>Rp {{ number_format($goal->current_amount, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($goal->target_amount, 0, ',', '.') }}</span>
                </div>
                <div class="mt-4 flex justify-end gap-3 text-sm">
                    <a class="text-slate-600" href="{{ route('app.saving-goals.edit', $goal) }}">Edit</a>
                    <form method="POST" action="{{ route('app.saving-goals.destroy', $goal) }}">
                        @csrf
                        @method('DELETE')
                        <button class="text-rose-600" onclick="return confirm('Hapus target ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-6 text-sm text-slate-500 shadow-sm">Belum ada target tabungan.</div>
        @endforelse
    </div>
</x-app.layout>
