<x-app.layout>
    <div x-data="{ open: false }">
        <x-app.section-header title="Target Tabungan" subtitle="Pantau progres impian keluarga.">
            <x-slot:actions>
                <x-app.button class="w-full sm:w-auto" @click="open = true">Tambah Target</x-app.button>
            </x-slot:actions>
        </x-app.section-header>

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
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-app.button variant="secondary" class="w-full sm:w-auto" type="button" @click="open = false">Batal</x-app.button>
                        <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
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
            <x-app.card>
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
            </x-app.card>
        @empty
            <x-app.card class="text-sm text-slate-500">Belum ada target tabungan.</x-app.card>
        @endforelse
    </div>
</x-app.layout>
