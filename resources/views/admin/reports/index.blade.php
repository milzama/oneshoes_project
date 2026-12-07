@extends('layouts.app', ['title' => 'Laporan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Laporan Pesanan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Rekap total pesanan dan pendapatan harian atau bulanan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-5 py-3 text-sm font-black text-slate-800 hover:bg-white dark:border-white/10 dark:bg-white/10 dark:text-white">
                    <i data-lucide="printer" class="h-4 w-4"></i>
                    Print
                </button>
                <a href="{{ route('admin.reports.export', request()->query()) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    Export CSV
                </a>
            </div>
        </div>

        <form method="GET" class="mt-8 grid gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 md:grid-cols-5">
            <label class="text-sm font-bold">Dari
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </label>
            <label class="text-sm font-bold">Sampai
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </label>
            <label class="text-sm font-bold">Bulan
                <select name="month" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                    <option value="">Semua</option>
                    @foreach(range(1, 12) as $month)
                        <option value="{{ $month }}" @selected((string) request('month') === (string) $month)>{{ DateTime::createFromFormat('!m', $month)->format('F') }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-bold">Tahun
                <input type="number" name="year" value="{{ request('year', now()->year) }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </label>
            <button class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Terapkan
            </button>
        </form>

        <div class="mt-8 grid gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Total Pesanan</p>
                <p class="mt-4 text-3xl font-black">{{ number_format($totalOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pendapatan</p>
                <p class="mt-4 text-3xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Paid</p>
                <p class="mt-4 text-3xl font-black">{{ number_format($paidOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pending</p>
                <p class="mt-4 text-3xl font-black">{{ number_format($pendingOrders) }}</p>
            </div>
        </div>

        <div class="mt-6 overflow-hidden rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-white/10">
                    <thead class="bg-slate-50/80 text-left text-xs uppercase text-slate-500 dark:bg-white/5 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Penyerahan</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                        @forelse($orders as $order)
                            <tr>
                                <td class="px-5 py-4">{{ $order->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-4 font-black">{{ $order->order_code }}</td>
                                <td class="px-5 py-4">{{ $order->user->name }}</td>
                                <td class="px-5 py-4">{{ $order->serviceSummaryWithQuantities() }}</td>
                                <td class="px-5 py-4 font-black">{{ $order->totalQuantity() }}</td>
                                <td class="px-5 py-4 font-bold">{{ \App\Models\Order::DELIVERY_METHODS[$order->delivery_method] ?? '-' }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-4"><x-payment-badge :status="$order->payment_status" /></td>
                                <td class="px-5 py-4 font-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-slate-500">Tidak ada data laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-4 dark:border-white/10">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
