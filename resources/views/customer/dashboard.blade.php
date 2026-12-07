@extends('layouts.app', ['title' => 'Dashboard Pelanggan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Halo, {{ auth()->user()->name }}</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Dashboard Pelanggan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Kelola pesanan, lihat status cuci sepatu, dan lanjutkan pembayaran QRIS.</p>
            </div>
            <a href="{{ route('customer.services') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="shopping-bag" class="h-4 w-4"></i>
                Pesan Layanan
            </a>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Total Pesanan</p>
                <p class="mt-4 text-3xl font-black">{{ number_format($totalOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pesanan Aktif</p>
                <p class="mt-4 text-3xl font-black">{{ number_format($activeOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Total Transaksi</p>
                <p class="mt-4 text-3xl font-black">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-8 rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-white/10 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-sm font-black">Notifikasi status pesanan</p>
                        @if($unreadNotifications > 0)
                            <span class="rounded-full bg-cyan-100 px-2.5 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">{{ $unreadNotifications }} baru</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Update terbaru saat pesanan diterima, dicuci, pengeringan, atau selesai.</p>
                </div>
                @if($unreadNotifications > 0)
                    <form action="{{ route('customer.notifications.read-all') }}" method="POST">
                        @csrf
                        <button class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-black text-slate-700 hover:bg-slate-50 dark:border-white/10 dark:text-slate-200 dark:hover:bg-white/10">
                            <i data-lucide="check-check" class="h-4 w-4"></i>
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>
            <div class="divide-y divide-slate-100 dark:divide-white/10">
                @forelse($notifications as $notification)
                    <form action="{{ route('customer.notifications.read', $notification) }}" method="POST">
                        @csrf
                        <button class="block w-full p-5 text-left transition hover:bg-cyan-50/60 dark:hover:bg-white/5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex gap-3">
                                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-500 dark:bg-white/10 dark:text-slate-300' : 'bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100' }}">
                                        <i data-lucide="{{ $notification->read_at ? 'bell' : 'bell-ring' }}" class="h-5 w-5"></i>
                                    </span>
                                    <div>
                                        <p class="font-black">{{ $notification->title }}</p>
                                        <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $notification->message }}</p>
                                        <p class="mt-2 text-xs font-bold text-slate-500 dark:text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    @if(! $notification->read_at)
                                        <span class="h-2.5 w-2.5 rounded-full bg-brand-500"></span>
                                    @endif
                                    <span class="inline-flex items-center gap-1 text-xs font-black text-brand-700 dark:text-cyan-200">
                                        Detail
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                    </span>
                                </div>
                            </div>
                        </button>
                    </form>
                @empty
                    <div class="p-10 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                            <i data-lucide="bell" class="h-6 w-6"></i>
                        </div>
                        <p class="mt-4 text-sm font-bold text-slate-500 dark:text-slate-300">Belum ada notifikasi status pesanan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[.85fr_1.15fr]">
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-black">Ringkasan status</p>
                    <i data-lucide="activity" class="h-5 w-5 text-brand-700 dark:text-cyan-200"></i>
                </div>
                <div class="mt-5 space-y-4">
                    @foreach(\App\Models\Order::STATUS_FLOW as $status => $label)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-bold">{{ $label }}</span>
                                <span class="font-black">{{ $statusSummary[$status] ?? 0 }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 dark:bg-white/10">
                                <div class="h-2 rounded-full bg-brand-500" style="width: {{ $totalOrders > 0 ? (($statusSummary[$status] ?? 0) / $totalOrders) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-white/10">
                    <p class="text-sm font-black">Pesanan terbaru</p>
                    <a href="{{ route('customer.orders.index') }}" class="text-sm font-black text-brand-700 dark:text-cyan-200">Riwayat</a>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse($latestOrders as $order)
                        <a href="{{ route('customer.orders.show', $order) }}" class="block p-5 transition hover:bg-cyan-50/60 dark:hover:bg-white/5">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                <div>
                                    <p class="font-black">{{ $order->order_code }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $order->serviceSummaryWithQuantities() }} - Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                    <p class="mt-1 text-xs font-bold text-brand-700 dark:text-cyan-200">Estimasi {{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</p>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <x-status-badge :status="$order->status" />
                                    <x-payment-badge :status="$order->payment_status" />
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-10 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                                <i data-lucide="shopping-bag" class="h-6 w-6"></i>
                            </div>
                            <p class="mt-4 text-sm font-bold text-slate-500 dark:text-slate-300">Belum ada pesanan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <x-about-contact />
    </section>
@endsection
