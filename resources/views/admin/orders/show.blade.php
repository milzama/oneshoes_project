@extends('layouts.app', ['title' => 'Detail Pesanan'])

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

    <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    Kembali
                </a>
                <h1 class="mt-3 text-3xl font-black tracking-normal">{{ $order->order_code }}</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $order->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-status-badge :status="$order->status" />
                <x-payment-badge :status="$order->payment_status" />
            </div>
        </div>

        <div class="mt-8 rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
            <x-status-stepper :status="$order->status" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_.8fr]">
            <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                <h2 class="text-lg font-black">Update Operasional</h2>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4" x-data="{ status: @js($order->status), missingBefore: @js(blank($order->before_clean_photo)), missingAfter: @js(blank($order->after_clean_photo)) }">
                    @csrf
                    @method('PUT')
                    <label class="block text-sm font-bold">Status Pesanan
                        <select name="status" x-model="status" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                            @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-bold">Status Pembayaran
                        <select name="payment_status" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                            <option value="pending" @selected($order->payment_status === 'pending')>Pending</option>
                            <option value="paid" @selected($order->payment_status === 'paid')>Paid</option>
                        </select>
                    </label>

                    <div x-show="status === 'selesai'" x-transition class="rounded-xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-400/20 dark:bg-cyan-400/10">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 dark:bg-slate-950 dark:text-cyan-100">
                                <i data-lucide="camera" class="h-5 w-5"></i>
                            </span>
                            <div>
                                <p class="text-sm font-black">Foto bukti penyelesaian</p>
                                <p class="mt-1 text-xs font-semibold leading-5 text-slate-500 dark:text-slate-300">
                                    Wajib diunggah saat status pesanan diubah menjadi Selesai.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <label class="block text-sm font-bold">Sebelum dicuci
                                @if($order->before_clean_photo)
                                    <img src="{{ asset($order->before_clean_photo) }}" alt="Foto sebelum dicuci {{ $order->order_code }}" class="mt-2 h-36 w-full rounded-xl object-cover">
                                @endif
                                <input type="file" name="before_clean_photo" accept="image/jpeg,image/png,image/webp" :required="status === 'selesai' && missingBefore" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 bg-white px-3 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-950 file:px-3 file:py-2 file:text-xs file:font-black file:text-white dark:border-white/10 dark:bg-slate-950 dark:file:bg-brand-500">
                            </label>

                            <label class="block text-sm font-bold">Sesudah dicuci
                                @if($order->after_clean_photo)
                                    <img src="{{ asset($order->after_clean_photo) }}" alt="Foto sesudah dicuci {{ $order->order_code }}" class="mt-2 h-36 w-full rounded-xl object-cover">
                                @endif
                                <input type="file" name="after_clean_photo" accept="image/jpeg,image/png,image/webp" :required="status === 'selesai' && missingAfter" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 bg-white px-3 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-950 file:px-3 file:py-2 file:text-xs file:font-black file:text-white dark:border-white/10 dark:bg-slate-950 dark:file:bg-brand-500">
                            </label>
                        </div>
                    </div>

                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                        <i data-lucide="refresh-cw" class="h-4 w-4"></i>
                        Update Pesanan
                    </button>
                </form>

                @if($order->payment_status === 'pending')
                    <form action="{{ route('admin.orders.verify-payment', $order) }}" method="POST" class="mt-3">
                        @csrf
                        <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-black text-emerald-700 hover:bg-emerald-100 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-100">
                            <i data-lucide="badge-check" class="h-4 w-4"></i>
                            Verifikasi Pembayaran
                        </button>
                    </form>
                @endif
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Detail Pelanggan</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Nama</dt>
                            <dd class="text-right font-black">{{ $order->user->name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Email</dt>
                            <dd class="text-right font-bold">{{ $order->user->email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Telepon</dt>
                            <dd class="text-right font-bold">{{ $order->user->phone ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Detail Layanan</h2>
                    <div class="mt-5 space-y-3 text-sm">
                        @foreach($displayItems as $item)
                            <div class="rounded-xl bg-slate-50 p-4 dark:bg-slate-950/50">
                                <div class="flex justify-between gap-4">
                                    <p class="font-black">{{ $item->service_name }}</p>
                                    <p class="font-bold">{{ $item->quantity }} pasang</p>
                                </div>
                                <div class="mt-2 grid gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 sm:grid-cols-3">
                                    <p>Harga Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                    <p>Durasi {{ $item->estimated_days ?? 3 }} hari</p>
                                    <p class="sm:text-right">Subtotal Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <dl class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Estimasi selesai</dt>
                            <dd class="text-right font-black">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</dd>
                        </div>
                    </dl>
                    <p class="mt-5 text-2xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Detail Sepatu</h2>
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

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Foto Hasil Pengerjaan</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Sebelum dicuci</p>
                            @if($order->before_clean_photo)
                                <a href="{{ asset($order->before_clean_photo) }}" target="_blank" class="mt-2 block overflow-hidden rounded-xl border border-slate-200 dark:border-white/10">
                                    <img src="{{ asset($order->before_clean_photo) }}" alt="Foto sebelum dicuci {{ $order->order_code }}" class="h-52 w-full object-cover transition hover:scale-[1.02]">
                                </a>
                            @else
                                <div class="mt-2 rounded-xl border border-dashed border-slate-300 p-5 text-center text-sm font-bold text-slate-500 dark:border-white/10 dark:text-slate-300">
                                    Belum diunggah.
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
                                    Belum diunggah.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <h2 class="text-lg font-black">Lokasi Penyerahan</h2>
                    @if($order->delivery_method === 'pickup')
                        <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/10 dark:text-cyan-100">
                            <i data-lucide="home" class="h-3.5 w-3.5"></i>
                            Pick up rumah pelanggan
                        </p>
                        <p class="mt-4 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $order->pickup_address ?: 'Alamat manual tidak diisi.' }}</p>
                        @if($order->pickup_location_url)
                            <a href="{{ $order->pickup_location_url }}" target="_blank" class="mt-3 inline-flex items-center gap-2 text-xs font-black text-brand-700 dark:text-cyan-100">
                                <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                Buka lokasi pelanggan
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
                    <h2 class="text-lg font-black">Pembayaran</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Metode</dt>
                            <dd class="font-black">{{ $order->payment->method ?? 'QRIS' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500 dark:text-slate-400">Transaction ID</dt>
                            <dd class="text-right font-bold">{{ $order->payment->transaction_id ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>
@endsection
