<x-app.layout>
    <div class="flex items-center justify-between" x-data="{ open: false }">
        <div>
            <h1 class="text-2xl font-semibold">Kategori</h1>
            <p class="text-sm text-slate-500">Kelola kategori default dan kustom keluarga.</p>
        </div>
        <button class="rounded-xl bg-slate-900 px-3 py-2 text-sm text-white" @click="open = true">Tambah Kategori</button>

        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" x-cloak>
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-lg">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Tambah Kategori</h2>
                    <button class="text-slate-400" @click="open = false">✕</button>
                </div>
                <form class="mt-4 space-y-4" method="POST" action="{{ route('app.categories.store') }}">
                    @csrf
                    <div>
                        <label class="text-sm">Nama</label>
                        <input name="name" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                    </div>
                    <div>
                        <label class="text-sm">Tipe</label>
                        <select name="type" class="mt-1 w-full rounded-xl border px-3 py-2" required>
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm">Ikon</label>
                        <input name="icon" class="mt-1 w-full rounded-xl border px-3 py-2">
                    </div>
                    <div>
                        <label class="text-sm">Warna (HEX)</label>
                        <input name="color" class="mt-1 w-full rounded-xl border px-3 py-2" placeholder="#10B981">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="rounded-xl border px-4 py-2 text-sm" @click="open = false">Batal</button>
                        <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $defaultCategories = $categories->whereNull('household_id');
        $customCategories = $categories->whereNotNull('household_id');
    @endphp

    <div class="mt-6 space-y-6">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold">Kategori Default</div>
                    <div class="text-xs text-slate-400">Disediakan sistem</div>
                </div>
                <div class="rounded-full bg-slate-100 px-3 py-1 text-xs">{{ $defaultCategories->count() }} item</div>
            </div>
            <div class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Ikon</th>
                            <th class="px-4 py-3">Warna</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($defaultCategories as $category)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs">{{ $category->type }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-xs">{{ $category->icon ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($category->color)
                                        <span class="inline-flex items-center gap-2">
                                            <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                            <span class="text-xs text-slate-500">{{ $category->color }}</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-xs text-slate-400">Terkunci</td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-6 text-center text-slate-500" colspan="5">Belum ada kategori default.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold">Kategori Kustom</div>
                    <div class="text-xs text-slate-400">Dibuat oleh keluarga kamu</div>
                </div>
                <div class="rounded-full bg-emerald-50 px-3 py-1 text-xs text-emerald-700">{{ $customCategories->count() }} item</div>
            </div>
            <div class="overflow-x-auto rounded-xl border">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Ikon</th>
                            <th class="px-4 py-3">Warna</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customCategories as $category)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs text-emerald-700">{{ $category->type }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-xs">{{ $category->icon ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($category->color)
                                        <span class="inline-flex items-center gap-2">
                                            <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                            <span class="text-xs text-slate-500">{{ $category->color }}</span>
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a class="text-slate-600" href="{{ route('app.categories.edit', $category) }}">Edit</a>
                                    <form class="inline" method="POST" action="{{ route('app.categories.destroy', $category) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ml-2 text-rose-600" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-6 text-center text-slate-500" colspan="5">Belum ada kategori kustom.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app.layout>
