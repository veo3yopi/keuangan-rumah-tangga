<x-app.layout>
    <div x-data="{ open: false }">
        <x-app.section-header title="Kategori" subtitle="Kelola kategori default dan kustom keluarga.">
            <x-slot:actions>
                <x-app.button class="w-full sm:w-auto" @click="open = true">Tambah Kategori</x-app.button>
            </x-slot:actions>
        </x-app.section-header>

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
                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <x-app.button variant="secondary" class="w-full sm:w-auto" type="button" @click="open = false">Batal</x-app.button>
                        <x-app.button class="w-full sm:w-auto">Simpan</x-app.button>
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
        <x-app.card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold">Kategori Default</div>
                    <div class="text-xs text-slate-400">Disediakan sistem</div>
                </div>
                <div class="rounded-full bg-slate-100 px-3 py-1 text-xs">{{ $defaultCategories->count() }} item</div>
            </div>
            <div class="space-y-3 md:hidden">
                @forelse ($defaultCategories as $category)
                    <x-app.card class="border border-slate-100">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold">{{ $category->name }}</div>
                                <div class="mt-1 text-xs text-slate-400">{{ $category->type }}</div>
                                <div class="mt-2 text-xs text-slate-500">{{ $category->icon ?? '-' }}</div>
                            </div>
                            <div class="text-right text-xs text-slate-400">Terkunci</div>
                        </div>
                        @if ($category->color)
                            <div class="mt-3 inline-flex items-center gap-2 text-xs text-slate-500">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                <span>{{ $category->color }}</span>
                            </div>
                        @endif
                    </x-app.card>
                @empty
                    <x-app.card class="border border-slate-100 text-center text-sm text-slate-500">Belum ada kategori default.</x-app.card>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto rounded-xl border md:block">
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
        </x-app.card>

        <x-app.card>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold">Kategori Kustom</div>
                    <div class="text-xs text-slate-400">Dibuat oleh keluarga kamu</div>
                </div>
                <div class="rounded-full bg-emerald-50 px-3 py-1 text-xs text-emerald-700">{{ $customCategories->count() }} item</div>
            </div>
            <div class="space-y-3 md:hidden">
                @forelse ($customCategories as $category)
                    <x-app.card class="border border-slate-100">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold">{{ $category->name }}</div>
                                <div class="mt-1 text-xs text-emerald-700">{{ $category->type }}</div>
                                <div class="mt-2 text-xs text-slate-500">{{ $category->icon ?? '-' }}</div>
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                <a class="text-slate-600" href="{{ route('app.categories.edit', $category) }}">Edit</a>
                                <form method="POST" action="{{ route('app.categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-rose-600" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                        @if ($category->color)
                            <div class="mt-3 inline-flex items-center gap-2 text-xs text-slate-500">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                <span>{{ $category->color }}</span>
                            </div>
                        @endif
                    </x-app.card>
                @empty
                    <x-app.card class="border border-slate-100 text-center text-sm text-slate-500">Belum ada kategori kustom.</x-app.card>
                @endforelse
            </div>
            <div class="hidden overflow-x-auto rounded-xl border md:block">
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
        </x-app.card>
    </div>
</x-app.layout>
