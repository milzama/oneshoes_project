@extends('layouts.app', ['title' => 'Checkout QRIS'])

@section('content')
    @php
        $displayItems = $order->items->isNotEmpty()
            ? $order->items
            : collect([(object) [
                'service_name' => $order->service?->name ?? 'Layanan',
                'quantity' => $order->quantity ?? 1,
                'unit_price' => $order->service?->price ?? $order->total_price,
                'subtotal' => $order->total_price,
                'estimated_days' => $order->service?->estimated_days ?? 3,
            ]]);
    @endphp

    <section class="mx-auto grid max-w-6xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[.9fr_1.1fr] lg:px-8">
        <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
            <a href="{{ route('customer.services') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Pilih layanan lain
            </a>
            <h1 class="mt-5 text-3xl font-black tracking-normal">Checkout QRIS</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Pesanan Anda sudah dibuat. Scan QRIS Cashi untuk menyelesaikan pembayaran.</p>

            <div class="mt-6 rounded-xl bg-slate-50 p-5 dark:bg-white/5">
                <div class="flex justify-between gap-4">
                    <span class="text-sm font-bold text-slate-500 dark:text-slate-300">Kode</span>
                    <span class="font-black">{{ $order->order_code }}</span>
                </div>
                <div class="mt-4">
                    <div class="flex justify-between gap-4">
                        <span class="text-sm font-bold text-slate-500 dark:text-slate-300">Layanan</span>
                        <span class="text-right font-black">{{ $order->totalQuantity() }} pasang</span>
                    </div>
                    <div class="mt-3 space-y-2">
                        @foreach($displayItems as $item)
                            <div class="rounded-xl bg-white p-3 text-sm dark:bg-slate-950/50">
                                <div class="flex justify-between gap-4">
                                    <span class="font-black">{{ $item->service_name }}</span>
                                    <span class="font-bold">{{ $item->quantity }} pasang</span>
                                </div>
                                <div class="mt-1 flex justify-between gap-4 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    <span>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                                    <span>Subtotal Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-4 flex justify-between gap-4">
                    <span class="text-sm font-bold text-slate-500 dark:text-slate-300">Estimasi selesai</span>
                    <span class="text-right font-black">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }} ({{ $order->maxEstimatedDays() }} hari)</span>
                </div>
                <div class="mt-4 flex justify-between gap-4">
                    <span class="text-sm font-bold text-slate-500 dark:text-slate-300">Total</span>
                    <span class="text-2xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                @if($payment?->amount)
                    <div class="mt-4 rounded-xl bg-rose-50 p-4 dark:bg-brand-500/10">
                        <div class="flex justify-between gap-4">
                            <span class="text-sm font-black text-brand-700 dark:text-rose-100">Nominal QRIS Cashi</span>
                            <span class="text-2xl font-black text-brand-700 dark:text-rose-100">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="mt-2 text-xs font-semibold text-slate-600 dark:text-slate-300">Bayar sesuai nominal QRIS yang tampil agar pembayaran mudah diverifikasi.</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 dark:border-white/10 dark:bg-slate-950/40">
                <p class="text-sm font-black">Deskripsi sepatu</p>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->shoe_description ?: 'Tidak ada deskripsi.' }}</p>

                @if($order->shoe_photo)
                    <img src="{{ asset($order->shoe_photo) }}" alt="Foto sepatu {{ $order->order_code }}" class="mt-4 h-56 w-full rounded-xl object-cover">
                @endif
            </div>

            <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 dark:border-white/10 dark:bg-slate-950/40">
                <p class="text-sm font-black">Metode penyerahan</p>
                <p class="mt-2 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/10 dark:text-cyan-100">
                    <i data-lucide="{{ $order->delivery_method === 'pickup' ? 'home' : 'map-pin' }}" class="h-3.5 w-3.5"></i>
                    {{ \App\Models\Order::DELIVERY_METHODS[$order->delivery_method] ?? '-' }}
                </p>

                @if($order->delivery_method === 'pickup')
                    <p class="mt-4 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->pickup_address ?: 'Alamat manual tidak diisi.' }}</p>
                    @if($order->pickup_location_url)
                        <a href="{{ $order->pickup_location_url }}" target="_blank" class="mt-3 inline-flex items-center gap-2 text-xs font-black text-brand-700 dark:text-cyan-100">
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                            Buka lokasi pelanggan
                        </a>
                    @endif
                @else
                    <p class="mt-4 text-sm font-black">{{ $order->drop_point_name }}</p>
                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->drop_point_address }}</p>
                @endif
            </div>

            <div class="mt-6">
                <x-status-stepper :status="$order->status" />
            </div>
        </div>

        <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Cashi QRIS</p>
                    <h2 class="mt-2 text-2xl font-black tracking-normal">Scan untuk membayar</h2>
                </div>
                <i data-lucide="scan-line" class="h-7 w-7 text-brand-700 dark:text-cyan-100"></i>
            </div>

            @if($cashiError)
                <div class="mt-8 rounded-xl border border-rose-200 bg-rose-50 p-5 text-sm font-bold leading-6 text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-100">
                    QRIS Cashi belum bisa dibuat: {{ $cashiError }}
                </div>
            @elseif($payment?->qr_url)
                <div class="mx-auto mt-8 max-w-sm rounded-2xl border-8 border-white bg-white p-4 shadow-soft dark:border-slate-800">
                    <img src="{{ $payment->qr_url }}" alt="QRIS pembayaran {{ $order->order_code }}" class="aspect-square w-full object-contain">
                </div>

                <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm dark:bg-white/5">
                    <div class="flex justify-between gap-4">
                        <span class="font-bold text-slate-500 dark:text-slate-300">ID Cashi</span>
                        <span class="text-right font-black">{{ $payment->transaction_id }}</span>
                    </div>
                    <div class="mt-3 flex justify-between gap-4">
                        <span class="font-bold text-slate-500 dark:text-slate-300">Berlaku sampai</span>
                        <span class="text-right font-black">{{ $payment->expires_at ? $payment->expires_at->format('d M Y H:i') : '-' }}</span>
                    </div>
                    @if($payment->checkout_url)
                        <a href="{{ $payment->checkout_url }}" target="_blank" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-black text-slate-800 hover:bg-slate-50 dark:border-white/10 dark:bg-slate-950 dark:text-white dark:hover:bg-white/10">
                            <i data-lucide="external-link" class="h-4 w-4"></i>
                            Buka halaman pembayaran Cashi
                        </a>
                    @endif
                </div>
            @else
                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-5 text-center text-sm font-bold text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">
                    QRIS belum tersedia. Muat ulang halaman checkout.
                </div>
            @endif

            <form action="{{ route('customer.orders.pay', $order) }}" method="POST" class="mt-8">
                @csrf
                <button @disabled(! $payment?->transaction_id || (bool) $cashiError) class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-brand-500">
                    <i data-lucide="badge-check" class="h-4 w-4"></i>
                    Cek Status Pembayaran
                </button>
            </form>
        </div>
    </section>
@endsection
