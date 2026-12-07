@extends('layouts.app', ['title' => 'Admin Dashboard'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin workspace</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Dashboard OneShoesOneClean</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Pantau performa laundry sepatu, pembayaran, dan progres operasional harian.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Buat Pesanan
            </a>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Total Pesanan</p>
                    <i data-lucide="package-check" class="h-5 w-5 text-brand-700 dark:text-cyan-200"></i>
                </div>
                <p class="mt-4 text-3xl font-black">{{ number_format($totalOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pendapatan</p>
                    <i data-lucide="wallet" class="h-5 w-5 text-emerald-600"></i>
                </div>
                <p class="mt-4 text-3xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pesanan Aktif</p>
                    <i data-lucide="loader" class="h-5 w-5 text-violet-600"></i>
                </div>
                <p class="mt-4 text-3xl font-black">{{ number_format($activeOrders) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pelanggan</p>
                    <i data-lucide="users" class="h-5 w-5 text-sky-600"></i>
                </div>
                <p class="mt-4 text-3xl font-black">{{ number_format($totalCustomers) }}</p>
            </div>
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Pending Bayar</p>
                    <i data-lucide="scan-line" class="h-5 w-5 text-amber-600"></i>
                </div>
                <p class="mt-4 text-3xl font-black">{{ number_format($pendingPayments) }}</p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1.4fr_.9fr]">
            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-black">Tren bulanan</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Jumlah pesanan dan pendapatan tahun ini.</p>
                    </div>
                    <i data-lucide="line-chart" class="h-5 w-5 text-brand-700 dark:text-cyan-200"></i>
                </div>
                <div class="mt-6 h-72">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-black">Komposisi status</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Distribusi proses operasional.</p>
                    </div>
                    <i data-lucide="pie-chart" class="h-5 w-5 text-brand-700 dark:text-cyan-200"></i>
                </div>
                <div class="mt-6 h-72">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="mt-8 rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-white/10">
                <div>
                    <p class="text-sm font-black">Pesanan terbaru</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Aktivitas terakhir dari pelanggan.</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                    Lihat semua
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-white/10">
                    <thead class="bg-slate-50/80 text-left text-xs uppercase text-slate-500 dark:bg-white/5 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Estimasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                        @forelse($latestOrders as $order)
                            <tr class="hover:bg-cyan-50/60 dark:hover:bg-white/5">
                                <td class="px-5 py-4 font-black">{{ $order->order_code }}</td>
                                <td class="px-5 py-4">{{ $order->user->name }}</td>
                                <td class="px-5 py-4">{{ $order->serviceSummaryWithQuantities() }}</td>
                                <td class="px-5 py-4 font-bold">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-4 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-about-contact />
    </section>
@endsection

@push('scripts')
    <script>
        const chartData = @json($chart);
        const currency = value => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);

        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Pesanan',
                        data: chartData.orders,
                        backgroundColor: 'rgba(6, 182, 212, .75)',
                        borderRadius: 10,
                    },
                    {
                        label: 'Pendapatan',
                        data: chartData.revenue,
                        type: 'line',
                        yAxisID: 'revenue',
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, .16)',
                        tension: .35,
                        fill: true,
                    }
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { usePointStyle: true } },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.dataset.label === 'Pendapatan'
                                ? `${ctx.dataset.label}: ${currency(ctx.parsed.y)}`
                                : `${ctx.dataset.label}: ${ctx.parsed.y}`
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    revenue: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { callback: value => currency(value) } },
                },
            },
        });

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: chartData.statusLabels,
                datasets: [{
                    data: chartData.status,
                    backgroundColor: ['#f59e0b', '#0ea5e9', '#06b6d4', '#8b5cf6', '#10b981'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
            },
        });
    </script>
@endpush
