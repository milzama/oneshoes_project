@extends('layouts.app', ['title' => $isPaid ? 'Nota Resmi' : 'Invoice Pembayaran'])

@section('content')
    @php
        $documentTitle = $isPaid ? 'Nota Resmi' : 'Invoice Pembayaran';
        $statusText = $isPaid ? 'Lunas' : 'Belum Lunas';
        $displayItems = $order->items->isNotEmpty()
            ? $order->items
            : collect([(object) [
                'service_name' => $order->service?->name ?? 'Layanan',
                'quantity' => $order->quantity ?? 1,
                'unit_price' => $order->service?->price ?? $order->total_price,
                'subtotal' => $order->total_price,
            ]]);
    @endphp

    <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col justify-between gap-3 print:hidden sm:flex-row sm:items-center">
            <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Kembali ke pesanan
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="printer" class="h-4 w-4"></i>
                {{ $isPaid ? 'Cetak Nota' : 'Cetak Invoice' }}
            </button>
        </div>

        <article class="relative overflow-hidden rounded-xl border border-slate-200 bg-white p-6 text-slate-950 shadow-soft print:rounded-none print:border-0 print:p-0 print:shadow-none sm:p-8">
            @unless($isPaid)
                <div class="pointer-events-none absolute inset-0 z-0 flex items-center justify-center">
                    <span class="-rotate-12 rounded-xl border-4 border-amber-500 px-8 py-4 text-4xl font-black uppercase tracking-normal text-amber-500 opacity-10 sm:text-6xl">
                        Belum Lunas
                    </span>
                </div>
            @endunless

            <div class="relative z-10">
                <div class="flex flex-col justify-between gap-6 border-b border-slate-200 pb-6 sm:flex-row">
                    <div>
                        <p class="text-sm font-black uppercase tracking-normal {{ $isPaid ? 'text-brand-700' : 'text-amber-600' }}">OneShoesOneClean</p>
                        <h1 class="mt-2 text-3xl font-black tracking-normal">{{ $documentTitle }}</h1>
                        <p class="mt-3 max-w-md text-sm leading-6 text-slate-600">
                            @if($isPaid)
                                Bukti transaksi lunas layanan laundry sepatu OneShoesOneClean yang diterbitkan otomatis oleh sistem.
                            @else
                                Tagihan pembayaran layanan laundry sepatu OneShoesOneClean. Invoice ini belum menjadi bukti pelunasan.
                            @endif
                        </p>
                    </div>
                    <div class="text-sm sm:text-right">
                        <p class="font-black text-slate-500">No. {{ $isPaid ? 'Nota' : 'Invoice' }}</p>
                        <p class="mt-1 text-xl font-black">{{ $receiptNumber }}</p>
                        <p class="mt-3 font-black text-slate-500">{{ $isPaid ? 'Tanggal Pembayaran' : 'Tanggal Invoice' }}</p>
                        <p class="mt-1 font-bold">
                            {{ $isPaid ? ($paymentDate?->format('d M Y H:i') ?? '-') : $order->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 border-b border-slate-200 py-6 sm:grid-cols-2">
                    <div>
                        <h2 class="text-sm font-black uppercase text-slate-500">Pelanggan</h2>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div>
                                <dt class="text-slate-500">Nama</dt>
                                <dd class="font-black">{{ $order->user->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Email</dt>
                                <dd class="font-bold">{{ $order->user->email }}</dd>
                            </div>
                        </dl>
                    </div>
                    <div>
                        <h2 class="text-sm font-black uppercase text-slate-500">Transaksi</h2>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div>
                                <dt class="text-slate-500">Kode Pesanan</dt>
                                <dd class="font-black">{{ $order->order_code }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Status Pembayaran</dt>
                                <dd class="font-black {{ $isPaid ? 'text-emerald-600' : 'text-amber-600' }}">{{ $statusText }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Estimasi Selesai</dt>
                                <dd class="font-bold">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">Metode</dt>
                                <dd class="font-bold">{{ $order->payment->method ?? 'QRIS' }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-500">ID Transaksi</dt>
                                <dd class="font-bold">{{ $isPaid ? ($order->payment->transaction_id ?? '-') : '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="overflow-hidden border-b border-slate-200 py-6">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
                                <th class="pb-3 font-black">Layanan</th>
                                <th class="pb-3 text-center font-black">Jumlah</th>
                                <th class="pb-3 text-right font-black">Harga</th>
                                <th class="pb-3 text-right font-black">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($displayItems as $item)
                                <tr class="align-top">
                                    <td class="py-4">
                                        <p class="font-black">{{ $item->service_name }}</p>
                                        @if($loop->first)
                                            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $order->shoe_description ?: 'Layanan laundry sepatu OneShoesOneClean.' }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 text-center font-bold">{{ $item->quantity ?? 1 }}</td>
                                    <td class="py-4 text-right font-bold">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="py-4 text-right font-black">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid gap-6 pt-6 sm:grid-cols-[1fr_280px]">
                    <div class="text-sm leading-6 text-slate-600">
                        <p class="font-black text-slate-950">Catatan resmi</p>
                        <p class="mt-2">
                            @if($isPaid)
                                Nota ini sah sebagai bukti transaksi lunas pelanggan di OneShoesOneClean. Simpan nota untuk kebutuhan pengambilan, komplain, atau arsip pembayaran.
                            @else
                                Invoice ini adalah tagihan pembayaran. Selesaikan pembayaran QRIS agar sistem menerbitkan nota resmi lunas.
                            @endif
                        </p>
                    </div>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Subtotal</dt>
                            <dd class="font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-slate-200 pt-3 text-lg">
                            <dt class="font-black">Total</dt>
                            <dd class="font-black {{ $isPaid ? 'text-brand-700' : 'text-amber-600' }}">Rp {{ number_format($order->total_price, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </article>
    </section>
@endsection
