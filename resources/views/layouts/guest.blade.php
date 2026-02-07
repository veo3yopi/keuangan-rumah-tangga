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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[var(--app-bg)] text-slate-900" theme>
        <div class="min-h-screen">
            <div class="mx-auto grid min-h-screen max-w-6xl grid-cols-1 items-center gap-8 px-6 py-10 lg:grid-cols-2">
                <div class="hidden lg:block">
                    <div class="rounded-[32px] bg-white p-10 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500 text-white text-lg font-semibold">K</div>
                            <div>
                                <div class="text-sm font-semibold">Keuangan</div>
                                <div class="text-xs text-slate-400">Kelola uang keluarga dengan rapi</div>
                            </div>
                        </div>
                        <div class="mt-8 space-y-4 text-sm text-slate-600">
                            <div class="flex items-center gap-3">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Catat pemasukan & pengeluaran secara real-time.
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Atur anggaran dan pantau progress tabungan.
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Satu dompet bersama untuk pasangan.
                            </div>
                        </div>
                        <div class="mt-10 rounded-2xl bg-gradient-to-br from-emerald-50 via-white to-white p-6">
                            <div class="text-sm font-semibold">Lebih rapi, lebih tenang.</div>
                            <div class="mt-2 text-xs text-slate-500">Rencanakan keuangan keluarga tanpa ribet.</div>
                        </div>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-md">
                    <div class="mb-6 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs text-emerald-700">Keuangan</div>
                        <h1 class="mt-3 text-2xl font-semibold">Masuk untuk mengelola keuangan</h1>
                        <p class="mt-2 text-sm text-slate-500">Pantau saldo, transaksi, dan target tabungan keluarga.</p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 shadow-sm">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
