@extends('layouts.app', ['title' => 'Tracking Pesanan'])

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

    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8" x-data="trackingPage()">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Riwayat pesanan
                </a>
                <h1 class="mt-3 text-3xl font-black tracking-normal">{{ $order->order_code }}</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Update terakhir {{ $order->updated_at->diffForHumans() }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('customer.orders.receipt', $order) }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-950 px-4 py-2 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                    <i data-lucide="receipt-text" class="h-4 w-4"></i>
                    {{ $order->payment_status === 'paid' ? 'Nota Resmi' : 'Invoice' }}
                </a>
                <x-status-badge :status="$order->status" />
                <x-payment-badge :status="$order->payment_status" />
            </div>
        </div>

        <div class="mt-8 rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Live tracking</p>
                    <h2 class="mt-2 text-2xl font-black tracking-normal">Progress pengerjaan sepatu</h2>
                </div>
                <span class="hidden items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-100 sm:inline-flex">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    Auto update
                </span>
            </div>
            <div class="mt-8">
                <x-status-stepper :status="$order->status" />
            </div>
            <div class="mt-6 rounded-xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-400/20 dark:bg-cyan-400/10">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 dark:bg-slate-950 dark:text-cyan-100">
                        <i data-lucide="calendar-clock" class="h-5 w-5"></i>
                    </span>
                    <div>
                        <p class="text-sm font-black">Estimasi selesai</p>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                            {{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : 'Belum tersedia' }}
                            <span class="font-bold">({{ $order->maxEstimatedDays() }} hari pengerjaan)</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
            <div class="space-y-6">
                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                <h2 class="text-lg font-black">Ringkasan</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500 dark:text-slate-400">Layanan</dt>
                        <dd class="mt-3 space-y-2">
                            @foreach($displayItems as $item)
                                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-950/50">
                                    <div class="flex justify-between gap-4">
                                        <span class="font-black">{{ $item->service_name }}</span>
                                        <span class="font-bold">{{ $item->quantity }} pasang</span>
                                    </div>
                                    <div class="mt-1 flex justify-between gap-4 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                        <span>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Penyerahan</dt>
                        <dd class="text-right font-black">{{ \App\Models\Order::DELIVERY_METHODS[$order->delivery_method] ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Estimasi selesai</dt>
                        <dd class="text-right font-black">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Total</dt>
                        <dd class="text-right text-xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Metode</dt>
                        <dd class="font-black">{{ $order->payment->method ?? 'QRIS' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-slate-500 dark:text-slate-400">Transaksi</dt>
                        <dd class="text-right font-bold">{{ $order->payment->transaction_id ?? '-' }}</dd>
                    </div>
                </dl>

                @if($order->payment_status === 'pending')
                    <a href="{{ route('customer.orders.checkout', $order) }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                        <i data-lucide="scan-line" class="h-4 w-4"></i>
                        Lanjut Bayar
                    </a>
                @endif
                </div>

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Lokasi penyerahan</h2>
                    @if($order->delivery_method === 'pickup')
                        <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/10 dark:text-cyan-100">
                            <i data-lucide="home" class="h-3.5 w-3.5"></i>
                            Pick up rumah pelanggan
                        </p>
                        <p class="mt-4 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->pickup_address ?: 'Alamat manual tidak diisi.' }}</p>
                        @if($order->pickup_location_url)
                            <a href="{{ $order->pickup_location_url }}" target="_blank" class="mt-3 inline-flex items-center gap-2 text-xs font-black text-brand-700 dark:text-cyan-100">
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                Buka lokasi
                            </a>
                        @endif
                    @else
                        <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/10 dark:text-cyan-100">
                            <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                            Drop point
                        </p>
                        <p class="mt-4 text-sm font-black">{{ $order->drop_point_name }}</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->drop_point_address }}</p>
                    @endif
                </div>

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Detail sepatu</h2>
                    <p class="mt-4 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->shoe_description ?: 'Tidak ada deskripsi.' }}</p>

                    @if($order->shoe_photo)
                        <a href="{{ asset($order->shoe_photo) }}" target="_blank" class="mt-4 block overflow-hidden rounded-xl border border-slate-200 dark:border-white/10">
                            <img src="{{ asset($order->shoe_photo) }}" alt="Foto sepatu {{ $order->order_code }}" class="h-64 w-full object-cover transition hover:scale-[1.02]">
                        </a>
                    @else
                        <div class="mt-4 rounded-xl border border-dashed border-slate-300 p-5 text-center text-sm font-bold text-slate-500 dark:border-white/10 dark:text-slate-300">
                            Foto sepatu belum diunggah.
                        </div>
                    @endif
                </div>

                @if($order->status === 'selesai' || $order->before_clean_photo || $order->after_clean_photo)
                    <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                        <h2 class="text-lg font-black">Foto hasil pengerjaan</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Perbandingan kondisi sepatu sebelum dan sesudah proses laundry.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Sebelum dicuci</p>
                                @if($order->before_clean_photo)
                                    <a href="{{ asset($order->before_clean_photo) }}" target="_blank" class="mt-2 block overflow-hidden rounded-xl border border-slate-200 dark:border-white/10">
                                        <img src="{{ asset($order->before_clean_photo) }}" alt="Foto sebelum dicuci {{ $order->order_code }}" class="h-52 w-full object-cover transition hover:scale-[1.02]">
                                    </a>
                                @else
                                    <div class="mt-2 rounded-xl border border-dashed border-slate-300 p-5 text-center text-sm font-bold text-slate-500 dark:border-white/10 dark:text-slate-300">
                                        Menunggu foto dari admin.
                                    </div>
                                @endif
                            </div>

                            <div>
                                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Sesudah dicuci</p>
                                @if($order->after_clean_photo)
                                    <a href="{{ asset($order->after_clean_photo) }}" target="_blank" class="mt-2 block overflow-hidden rounded-xl border border-slate-200 dark:border-white/10">
                                        <img src="{{ asset($order->after_clean_photo) }}" alt="Foto sesudah dicuci {{ $order->order_code }}" class="h-52 w-full object-cover transition hover:scale-[1.02]">
                                    </a>
                                @else
                                    <div class="mt-2 rounded-xl border border-dashed border-slate-300 p-5 text-center text-sm font-bold text-slate-500 dark:border-white/10 dark:text-slate-300">
                                        Menunggu foto dari admin.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                <h2 class="text-lg font-black">Timeline status</h2>
                <div class="mt-6 space-y-5">
                    @foreach($statuses as $key => $label)
                        @php
                            $keys = array_keys($statuses);
                            $isActive = array_search($key, $keys, true) <= array_search($order->status, $keys, true);
                        @endphp
                        <div class="flex gap-4" data-aos="fade-left" data-aos-delay="{{ $loop->index * 80 }}">
                            <div class="flex flex-col items-center">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $isActive ? 'bg-brand-500 text-white shadow-glow' : 'bg-slate-100 text-slate-400 dark:bg-white/10' }}">
                                    <i data-lucide="{{ $isActive ? 'check' : 'circle' }}" class="h-5 w-5"></i>
                                </span>
                                @unless($loop->last)
                                    <span class="h-10 w-1 rounded-full {{ $isActive ? 'bg-brand-500' : 'bg-slate-200 dark:bg-white/10' }}"></span>
                                @endunless
                            </div>
                            <div class="pb-4">
                                <p class="font-black">{{ $label }}</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $isActive ? 'Tahap ini sudah tercatat pada sistem.' : 'Menunggu update dari admin.' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function trackingPage() {
            return {
                currentStatus: @json($order->status),
                init() {
                    setInterval(() => this.poll(), 15000);
                },
                async poll() {
                    const response = await fetch(@json(route('customer.orders.status', $order)), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!response.ok) return;
                    const data = await response.json();
                    if (data.status !== this.currentStatus) {
                        this.currentStatus = data.status;
                        window.dispatchEvent(new CustomEvent('toast', { detail: { message: `Status berubah menjadi ${data.status_label}` } }));
                        setTimeout(() => window.location.reload(), 900);
                    }
                }
            };
        }
    </script>
@endpush
