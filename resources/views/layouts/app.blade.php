<!DOCTYPE html>
<html lang="id" x-data="shell()" x-init="init()" :class="{ 'dark': dark }" @toast.window="notify($event.detail.message, $event.detail.type || 'success')">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'OneShoesOneClean' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            500: '#dc2626',
                            600: '#c1121f',
                            700: '#991b1b',
                            900: '#5f1118'
                        },
                        ink: '#181113'
                    },
                    boxShadow: {
                        soft: '0 20px 50px rgba(24, 17, 19, .08)',
                        glow: '0 20px 70px rgba(220, 38, 38, .22)'
                    }
                }
            }
        };
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { letter-spacing: 0; }
        .mesh-bg {
            background:
                radial-gradient(circle at top left, rgba(220, 38, 38, .12), transparent 32rem),
                radial-gradient(circle at bottom right, rgba(248, 113, 113, .10), transparent 26rem),
                linear-gradient(135deg, #ffffff 0%, #fff7f7 52%, #f8fafc 100%);
        }
        .dark .mesh-bg {
            background:
                radial-gradient(circle at top left, rgba(248, 113, 113, .14), transparent 32rem),
                radial-gradient(circle at bottom right, rgba(127, 29, 29, .24), transparent 28rem),
                linear-gradient(135deg, #0f0f10 0%, #1f1718 50%, #111113 100%);
        }
        html:not(.dark) a.bg-slate-950,
        html:not(.dark) button.bg-slate-950 {
            background-color: #dc2626;
        }
        html:not(.dark) a.bg-slate-950:hover,
        html:not(.dark) button.bg-slate-950:hover {
            background-color: #991b1b;
        }
        html:not(.dark) .bg-cyan-50,
        html:not(.dark) .hover\:bg-cyan-50\/60:hover {
            background-color: #fff1f2 !important;
        }
        html:not(.dark) .bg-cyan-100 {
            background-color: #ffe4e6 !important;
        }
        html:not(.dark) .border-cyan-100 {
            border-color: #ffe4e6 !important;
        }
        html:not(.dark) .border-cyan-200 {
            border-color: #fecdd3 !important;
        }
        html:not(.dark) .ring-cyan-100,
        html:not(.dark) .focus\:ring-cyan-100:focus {
            --tw-ring-color: #ffe4e6 !important;
        }
        .dark .dark\:bg-slate-950 {
            background-color: #111113 !important;
        }
        .dark .dark\:bg-slate-900 {
            background-color: #18181b !important;
        }
        .dark .dark\:bg-slate-950\/40 {
            background-color: rgba(17, 17, 19, .48) !important;
        }
        .dark .dark\:bg-slate-950\/50 {
            background-color: rgba(17, 17, 19, .58) !important;
        }
        .dark .dark\:bg-slate-950\/70 {
            background-color: rgba(17, 17, 19, .78) !important;
        }
        .dark .dark\:bg-slate-950\/80 {
            background-color: rgba(17, 17, 19, .88) !important;
        }
        .dark .dark\:border-slate-800,
        .dark .dark\:border-cyan-950 {
            border-color: #3a1f24 !important;
        }
        .dark .dark\:bg-cyan-400\/10 {
            background-color: rgba(248, 113, 113, .12) !important;
        }
        .dark .dark\:bg-cyan-400\/15 {
            background-color: rgba(248, 113, 113, .16) !important;
        }
        .dark .dark\:border-cyan-400\/20 {
            border-color: rgba(248, 113, 113, .28) !important;
        }
        .dark .dark\:text-cyan-100 {
            color: #ffe4e6 !important;
        }
        .dark .dark\:text-cyan-200 {
            color: #fecaca !important;
        }
        .dark .dark\:ring-cyan-400\/10,
        .dark .dark\:focus\:ring-cyan-400\/10:focus {
            --tw-ring-color: rgba(248, 113, 113, .16) !important;
        }
        .skeleton {
            background: linear-gradient(90deg, rgba(148, 163, 184, .18), rgba(148, 163, 184, .34), rgba(148, 163, 184, .18));
            background-size: 220% 100%;
            animation: shimmer 1.2s infinite;
        }
        @keyframes shimmer {
            0% { background-position: 100% 0; }
            100% { background-position: -100% 0; }
        }
    </style>

    @stack('head')
</head>
<body class="mesh-bg min-h-screen text-slate-900 antialiased dark:text-slate-100">
    <script>
        window.flashMessages = {
            success: @json(session('success')),
            error: @json(session('error') ?? (isset($errors) ? $errors->first() : null)),
        };
    </script>

    <div class="min-h-screen">
        <nav class="sticky top-0 z-40 border-b border-white/50 bg-white/80 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/70">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-white p-1 shadow-glow ring-1 ring-slate-200 dark:ring-white/15">
                        <img src="{{ asset('images/brand/oneshoes-logo.png') }}" alt="Logo OneShoesOneClean" class="h-full w-full object-contain">
                    </span>
                    <span>
                        <span class="block text-base font-black leading-tight tracking-normal">OneShoesOneClean</span>
                        <span class="block text-xs font-medium text-slate-500 dark:text-slate-400">Laundry sepatu digital</span>
                    </span>
                </a>

                <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10 md:hidden" @click="navOpen = !navOpen" aria-label="Menu">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>

                <div class="hidden items-center gap-2 md:flex">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Dashboard</a>
                            <a href="{{ route('admin.orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Pesanan</a>
                            <a href="{{ route('admin.services.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Layanan</a>
                            <a href="{{ route('admin.testimonials.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Testimoni</a>
                            <a href="{{ route('admin.reports.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Laporan</a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Dashboard</a>
                            <a href="{{ route('customer.services') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Layanan</a>
                            <a href="{{ route('customer.orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Pesanan</a>
                            <a href="{{ route('customer.profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Profil</a>
                        @endif

                        <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10" @click="toggleDark()" aria-label="Mode gelap">
                            <i data-lucide="moon" class="h-5 w-5"></i>
                        </button>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-slate-950 px-4 py-2 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-600">
                                <i data-lucide="log-out" class="h-4 w-4"></i>
                                Keluar
                            </button>
                        </form>
                    @else
                        <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10" @click="toggleDark()" aria-label="Mode gelap">
                            <i data-lucide="moon" class="h-5 w-5"></i>
                        </button>
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-lg bg-slate-950 px-4 py-2 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-600">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>

            <div x-cloak x-show="navOpen" x-transition class="border-t border-slate-200 bg-white px-4 py-3 dark:border-white/10 dark:bg-slate-950 md:hidden">
                <div class="flex flex-col gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Dashboard</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.customers.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Pelanggan</a>
                            <a href="{{ route('admin.orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Pesanan</a>
                            <a href="{{ route('admin.services.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Layanan</a>
                            <a href="{{ route('admin.testimonials.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Testimoni</a>
                            <a href="{{ route('admin.reports.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Laporan</a>
                        @else
                            <a href="{{ route('customer.services') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Layanan</a>
                            <a href="{{ route('customer.orders.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Pesanan</a>
                            <a href="{{ route('customer.profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Profil</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Masuk</a>
                        <a href="{{ route('register') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-white/10">Daftar</a>
                    @endauth
                    <button type="button" class="mt-1 inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:border-white/10 dark:text-slate-200 dark:hover:bg-white/10" @click="toggleDark()" aria-label="Ubah mode tampilan">
                        <i data-lucide="moon" class="h-4 w-4" x-show="!dark"></i>
                        <i data-lucide="sun" class="h-4 w-4" x-show="dark"></i>
                        <span x-text="dark ? 'Mode cerah' : 'Mode gelap'"></span>
                    </button>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    </div>

    <div x-cloak x-show="toast.show" x-transition class="fixed right-4 top-20 z-50 w-[calc(100%-2rem)] max-w-sm rounded-xl border border-white/70 bg-white p-4 shadow-soft dark:border-white/10 dark:bg-slate-900">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg" :class="toast.type === 'error' ? 'bg-rose-100 text-rose-600 dark:bg-rose-500/15' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15'">
                <i :data-lucide="toast.type === 'error' ? 'circle-alert' : 'circle-check'" class="h-5 w-5"></i>
            </span>
            <div>
                <p class="text-sm font-bold" x-text="toast.type === 'error' ? 'Perlu dicek' : 'Berhasil'"></p>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300" x-text="toast.message"></p>
            </div>
            <button type="button" class="ml-auto rounded-lg p-1 text-slate-400 hover:bg-slate-100 dark:hover:bg-white/10" @click="toast.show = false" aria-label="Tutup">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>
        </div>
    </div>

    <script>
        function shell() {
            return {
                dark: localStorage.getItem('osc-theme') === 'dark',
                navOpen: false,
                toast: { show: false, message: '', type: 'success' },
                init() {
                    this.applyTheme();
                    if (window.AOS) AOS.init({ once: true, duration: 650, easing: 'ease-out-cubic' });
                    if (window.lucide) lucide.createIcons();

                    const flash = window.flashMessages || {};
                    if (flash.success) this.notify(flash.success);
                    if (flash.error) this.notify(flash.error, 'error');
                },
                applyTheme() {
                    document.documentElement.classList.toggle('dark', this.dark);
                },
                toggleDark() {
                    this.dark = !this.dark;
                    localStorage.setItem('osc-theme', this.dark ? 'dark' : 'light');
                    this.applyTheme();
                },
                notify(message, type = 'success') {
                    this.toast = { show: true, message, type };
                    this.$nextTick(() => window.lucide && lucide.createIcons());
                    setTimeout(() => this.toast.show = false, 4200);
                },
            };
        }
    </script>

    @stack('scripts')
</body>
</html>
