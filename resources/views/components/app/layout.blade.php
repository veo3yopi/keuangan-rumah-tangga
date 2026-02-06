<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keuangan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3F5F8] text-slate-900">
    <div class="min-h-screen">
        <div class="mx-auto flex min-h-screen max-w-7xl gap-6 px-4 py-4 md:px-6 md:py-6">
            <aside class="hidden w-64 shrink-0 rounded-2xl bg-white p-4 shadow-sm md:block">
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

                <div class="mt-6 rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 via-white to-white p-4 text-sm">
                    <div class="font-semibold">Upgrade ke Pro</div>
                    <div class="mt-1 text-xs text-emerald-700">Buka limit dompet & target tanpa batas.</div>
                    <button class="mt-3 w-full rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Upgrade sekarang</button>
                </div>
            </aside>

            <div class="flex-1 space-y-6">
                <header class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white px-4 py-4 shadow-sm md:px-5">
                    <div class="flex items-center gap-3">
                        <div class="text-lg font-semibold">Ringkasan</div>
                        <div class="rounded-full bg-emerald-100 px-3 py-1 text-xs text-emerald-700">{{ now()->format('d M Y') }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="rounded-xl bg-slate-900 px-3 py-2 text-xs text-white" href="{{ route('app.transactions.create') }}">Tambah Transaksi</a>
                        <div class="hidden items-center gap-2 rounded-full border bg-white px-3 py-2 text-xs text-slate-500 md:flex">
                            <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                            Cari transaksi, kategori...
                        </div>
                        <div class="flex items-center gap-2 rounded-full border px-2 py-1">
                            <div class="h-8 w-8 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden text-xs md:block">
                                <div class="font-semibold">{{ auth()->user()->name }}</div>
                                <div class="text-slate-400">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-xl border px-3 py-2 text-xs">Logout</button>
                        </form>
                    </div>
                </header>

                <div class="block md:hidden">
                    <details class="rounded-2xl bg-white p-4 shadow-sm">
                        <summary class="cursor-pointer text-sm font-semibold text-slate-700">Menu</summary>
                        <nav class="mt-3 space-y-1 text-sm">
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.dashboard') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.dashboard') }}">Dashboard</a>
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.accounts.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.accounts.index') }}">Dompet</a>
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.transactions.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.transactions.index') }}">Transaksi</a>
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.categories.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.categories.index') }}">Kategori</a>
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.budgets.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.budgets.index') }}">Anggaran</a>
                            <a class="block rounded-xl px-3 py-2 {{ request()->routeIs('app.saving-goals.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}" href="{{ route('app.saving-goals.index') }}">Target Tabungan</a>
                        </nav>
                    </details>
                </div>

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
</body>
</html>
