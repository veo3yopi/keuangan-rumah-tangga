<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keuangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[var(--app-bg)] text-slate-900" theme>
    <div class="min-h-screen" x-data="{ sidebarOpen: false }">
        <div class="mx-auto flex min-h-screen max-w-7xl gap-6 px-4 py-4 md:px-6 md:py-6">
            <aside class="hidden w-64 shrink-0 rounded-2xl bg-[var(--card-bg)] p-4 shadow-sm md:block">
                <div class="mb-6 flex items-center gap-3 px-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500 text-white font-semibold">K</div>
                    <div>
                        <div class="text-sm font-semibold">Keuangan</div>
                        <div class="text-xs text-slate-400">{{ auth()->user()->household?->name }}</div>
                    </div>
                </div>
                <div class="mb-4 px-2 text-[11px] font-semibold uppercase tracking-wide text-slate-400">Menu</div>
                <nav class="space-y-1 text-sm">
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.dashboard') }}">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Dashboard
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.accounts.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.accounts.index') }}">Dompet</a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.transactions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.transactions.index') }}">Transaksi</a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.categories.index') }}">Kategori</a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.budgets.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.budgets.index') }}">Anggaran</a>
                    <a class="flex items-center gap-3 rounded-xl px-3 py-2 {{ request()->routeIs('app.saving-goals.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.saving-goals.index') }}">Target Tabungan</a>
                </nav>

                <div class="mt-6 rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-amber-50 to-white p-4 text-sm">
                    <div class="font-semibold">Upgrade ke Pro</div>
                    <div class="mt-1 text-xs text-emerald-700">Buka limit dompet & target tanpa batas.</div>
                    <button class="mt-3 w-full rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Upgrade sekarang</button>
                </div>
            </aside>

            <div class="flex-1 space-y-6 pb-24 md:pb-6">
                <x-app.card class="rounded-3xl lg:rounded-[32px]">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Ringkasan</div>
                            <div class="text-lg font-semibold">Halo, {{ auth()->user()->name }}</div>
                            <div class="mt-1 hidden text-xs text-slate-500 sm:block">Pantau pengeluaran dan pemasukan rumah tangga.</div>
                        </div>
                        <div class="self-start rounded-full bg-[var(--accent-weak)] px-3 py-1 text-xs text-emerald-700 sm:self-auto">{{ now()->format('d M Y') }}</div>
                    </div>

                    <div class="mt-3 space-y-2">
                        <x-app.button class="inline-flex" href="{{ route('app.transactions.create') }}">Tambah Transaksi</x-app.button>
                        <div class="hidden items-center gap-2 rounded-full border bg-white px-3 py-2 text-xs text-slate-500 sm:flex">
                            <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                            Cari transaksi, kategori...
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            @php $headerAvatar = auth()->user()->getFirstMediaUrl('avatar'); @endphp
                            <div class="flex items-center gap-2 rounded-full border px-2 py-1">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs text-white overflow-hidden">
                                    @if ($headerAvatar)
                                        <img src="{{ $headerAvatar }}" alt="Avatar" class="h-full w-full object-cover" width="32" height="32" loading="lazy">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="hidden text-xs md:block">
                                    <div class="font-semibold">{{ auth()->user()->name }}</div>
                                    <div class="text-slate-400">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-app.button variant="secondary" size="sm" type="submit">Logout</x-app.button>
                            </form>
                        </div>
                    </div>
                </x-app.card>

                @if (session('status'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>
    <div class="fixed inset-0 z-40 bg-slate-900/40 md:hidden" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" x-cloak></div>
    <aside class="fixed inset-y-0 left-0 z-50 w-72 max-w-[80%] translate-x-[-100%] rounded-r-3xl bg-white p-4 shadow-lg transition md:hidden"
        :class="sidebarOpen ? 'translate-x-0' : 'translate-x-[-100%]'" x-cloak>
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500 font-semibold text-white">K</div>
                <div>
                    <div class="text-sm font-semibold">Keuangan</div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->household?->name }}</div>
                </div>
            </div>
            <button class="rounded-xl border px-3 py-2 text-xs" @click="sidebarOpen = false">Tutup</button>
        </div>
        <div class="mb-4 px-2 text-[11px] font-semibold uppercase tracking-wide text-slate-400">Menu</div>
        <nav class="space-y-1 text-sm">
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.dashboard') }}">Dashboard</a>
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.accounts.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.accounts.index') }}">Dompet</a>
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.transactions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.transactions.index') }}">Transaksi</a>
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.categories.index') }}">Kategori</a>
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.budgets.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.budgets.index') }}">Anggaran</a>
            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.saving-goals.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.saving-goals.index') }}">Target Tabungan</a>
        </nav>
        <div class="mt-6 rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-amber-50 to-white p-4 text-sm">
            <div class="font-semibold">Upgrade ke Pro</div>
            <div class="mt-1 text-xs text-emerald-700">Buka limit dompet & target tanpa batas.</div>
            <button class="mt-3 w-full rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Upgrade sekarang</button>
        </div>
    </aside>
    <nav class="fixed bottom-0 left-0 right-0 z-30 border-t bg-white/95 px-4 py-3 backdrop-blur md:hidden">
        <div class="mx-auto grid max-w-md grid-cols-5 gap-2 text-[10px]">
            <a class="flex flex-col items-center gap-1 {{ request()->routeIs('app.dashboard') ? 'text-emerald-700 font-semibold' : 'text-slate-500' }}" href="{{ route('app.dashboard') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-10.5Z"/>
                </svg>
                <span>Beranda</span>
            </a>
            <a class="flex flex-col items-center gap-1 {{ request()->routeIs('app.accounts.*') ? 'text-emerald-700 font-semibold' : 'text-slate-500' }}" href="{{ route('app.accounts.index') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="6" width="18" height="12" rx="2"/>
                    <path d="M3 10h18"/>
                </svg>
                <span>Dompet</span>
            </a>
            <a class="flex flex-col items-center gap-1 {{ request()->routeIs('app.transactions.*') ? 'text-emerald-700 font-semibold' : 'text-slate-500' }}" href="{{ route('app.transactions.index') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M7 7h10M7 12h6M7 17h8"/>
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                </svg>
                <span>Transaksi</span>
            </a>
            <a class="flex flex-col items-center gap-1 {{ request()->routeIs('app.budgets.*') ? 'text-emerald-700 font-semibold' : 'text-slate-500' }}" href="{{ route('app.budgets.index') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 19h16M6 16V9m6 7V5m6 11v-4"/>
                </svg>
                <span>Anggaran</span>
            </a>
            <a class="flex flex-col items-center gap-1 {{ request()->routeIs('app.saving-goals.*') ? 'text-emerald-700 font-semibold' : 'text-slate-500' }}" href="{{ route('app.saving-goals.index') }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 10a4 4 0 0 1 4-4h8a4 4 0 1 1 0 8H8a4 4 0 0 1-4-4Z"/>
                    <path d="M8 18h8"/>
                </svg>
                <span>Tabungan</span>
            </a>
        </div>
    </nav>
    @livewireScripts
</body>
</html>
