<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                50: '#fff1f2',
                                100: '#ffe4e6',
                                500: '#dc2626',
                                600: '#c1121f',
                                700: '#991b1b'
                            }
                        },
                        boxShadow: {
                            soft: '0 20px 50px rgba(24, 17, 19, .08)',
                            glow: '0 20px 70px rgba(220, 38, 38, .22)'
                        }
                    }
                }
            };
        </script>
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body {
                background:
                    radial-gradient(circle at top left, rgba(220, 38, 38, .10), transparent 30rem),
                    linear-gradient(135deg, #ffffff 0%, #fff7f7 52%, #f8fafc 100%);
            }
        </style>
    </head>
    <body class="text-slate-900 antialiased">
        <div class="min-h-screen grid lg:grid-cols-[.95fr_1.05fr]">
            <div class="hidden bg-gradient-to-br from-brand-700 via-brand-600 to-red-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <a href="/" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-glow ring-1 ring-white/40">
                        <img src="{{ asset('images/brand/oneshoes-logo.png') }}" alt="Logo OneShoesOneClean" class="h-full w-full object-contain">
                    </span>
                    <span>
                        <span class="block text-lg font-black">OneShoesOneClean</span>
                        <span class="block text-xs font-semibold text-rose-100">Laundry sepatu digital</span>
                    </span>
                </a>
                <div>
                    <p class="max-w-lg text-4xl font-black leading-tight">Kelola pesanan, pembayaran QRIS, dan tracking sepatu dalam satu sistem.</p>
                    <p class="mt-5 max-w-md text-sm leading-7 text-slate-300">Dashboard modern untuk UMKM laundry sepatu dengan role admin dan pelanggan.</p>
                </div>
                <div class="grid grid-cols-3 gap-3 text-sm">
                    <div class="rounded-xl bg-white/10 p-4 ring-1 ring-white/20">
                        <p class="text-2xl font-black">QRIS</p>
                        <p class="mt-1 text-slate-300">Simulasi bayar</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4 ring-1 ring-white/20">
                        <p class="text-2xl font-black">Live</p>
                        <p class="mt-1 text-slate-300">Tracking</p>
                    </div>
                    <div class="rounded-xl bg-white/10 p-4 ring-1 ring-white/20">
                        <p class="text-2xl font-black">CSV</p>
                        <p class="mt-1 text-slate-300">Laporan</p>
                    </div>
                </div>
            </div>

            <div class="flex min-h-screen flex-col justify-center px-4 py-10 sm:px-6 lg:px-14">
                <div class="mx-auto w-full max-w-md">
                    <a href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                        <span class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-glow ring-1 ring-rose-100">
                            <img src="{{ asset('images/brand/oneshoes-logo.png') }}" alt="Logo OneShoesOneClean" class="h-full w-full object-contain">
                        </span>
                        <span>
                            <span class="block text-lg font-black">OneShoesOneClean</span>
                            <span class="block text-xs font-semibold text-slate-500">Laundry sepatu digital</span>
                        </span>
                    </a>

                    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-soft">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        <script>
            if (window.lucide) {
                lucide.createIcons();
            }
        </script>
    </body>
</html>
