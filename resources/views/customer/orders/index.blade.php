@extends('layouts.app', ['title' => 'Riwayat Pesanan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Pelanggan</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Riwayat Pesanan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Lacak semua transaksi laundry sepatu Anda.</p>
            </div>
            <a href="{{ route('customer.services') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Pesan Lagi
            </a>
        </div>

        <form method="GET" class="mt-8 grid gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 sm:grid-cols-[1fr_220px_auto]">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari kode atau layanan" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </div>
            <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                <option value="">Semua status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filter
            </button>
        </form>

        <div class="mt-8 space-y-4">
            @forelse($orders as $order)
                <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/10">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <a href="{{ route('customer.orders.show', $order) }}" class="block">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-lg font-black">{{ $order->order_code }}</p>
                                <x-status-badge :status="$order->status" />
                                <x-payment-badge :status="$order->payment_status" />
                            </div>
                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                            <p class="mt-3 font-bold">{{ $order->serviceSummaryWithQuantities() }}</p>
                            <p class="mt-1 text-sm font-semibold text-slate-500 dark:text-slate-400">
                                {{ $order->totalQuantity() }} pasang sepatu - {{ \App\Models\Order::DELIVERY_METHODS[$order->delivery_method] ?? '-' }}
                            </p>
                            <p class="mt-2 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                                <i data-lucide="calendar-clock" class="h-3.5 w-3.5"></i>
                                Estimasi {{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}
                            </p>
                        </a>
                        <div class="min-w-64">
                            <p class="mb-3 text-right text-xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <x-status-stepper :status="$order->status" />
                            <a href="{{ route('customer.orders.receipt', $order) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-black text-slate-800 hover:border-brand-500 hover:text-brand-700 dark:border-white/10 dark:bg-white/10 dark:text-white">
                                <i data-lucide="receipt-text" class="h-4 w-4"></i>
                                {{ $order->payment_status === 'paid' ? 'Nota Resmi' : 'Invoice' }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-white/70 bg-white/85 p-10 text-center shadow-soft dark:border-white/10 dark:bg-white/10">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                        <i data-lucide="package-open" class="h-6 w-6"></i>
                    </div>
                    <p class="mt-4 text-sm font-bold text-slate-500">Belum ada riwayat pesanan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">{{ $orders->links() }}</div>
    </section>
@endsection
