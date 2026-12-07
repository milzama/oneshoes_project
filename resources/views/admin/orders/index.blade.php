@extends('layouts.app', ['title' => 'Data Pesanan'])

@section('content')
    <section
        class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8"
        x-data="adminOrderForm(
            @js($services->map(fn ($service) => [
                'id' => $service->id,
                'name' => $service->name,
                'description' => $service->description,
                'price' => (float) $service->price,
                'estimated_days' => $service->estimated_days,
            ])->values()),
            @js(isset($errors) && $errors->any()),
            {
                customerMode: @js(old('customer_mode', 'existing')),
                serviceId: @js((string) old('service_id', '')),
                quantity: @js((int) old('quantity', 1)),
                deliveryMethod: @js(old('delivery_method', 'drop_point')),
                pickupLocationUrl: @js(old('pickup_location_url', '')),
            }
        )"
    >
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Data Pesanan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Kelola pesanan, status pengerjaan, dan verifikasi pembayaran.</p>
            </div>
            <button type="button" @click="open = true" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Pesanan
            </button>
        </div>

        <form method="GET" class="mt-8 grid gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 lg:grid-cols-[1fr_180px_180px_auto]">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari kode, pelanggan, atau layanan" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </div>
            <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                <option value="">Semua status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="payment_status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                <option value="">Semua pembayaran</option>
                <option value="pending" @selected(request('payment_status') === 'pending')>Pending</option>
                <option value="paid" @selected(request('payment_status') === 'paid')>Paid</option>
            </select>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filter
            </button>
        </form>

        <div class="mt-6 overflow-hidden rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-white/10">
                    <thead class="bg-slate-50/80 text-left text-xs uppercase text-slate-500 dark:bg-white/5 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Jumlah</th>
                            <th class="px-5 py-3">Penyerahan</th>
                            <th class="px-5 py-3">Estimasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                        @forelse($orders as $order)
                            <tr class="hover:bg-cyan-50/60 dark:hover:bg-white/5">
                                <td class="px-5 py-4 font-black">{{ $order->order_code }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-bold">{{ $order->user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $order->user->phone ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $order->serviceSummaryWithQuantities() }}</td>
                                <td class="px-5 py-4 font-black">{{ $order->totalQuantity() }} pasang</td>
                                <td class="px-5 py-4 font-bold">{{ \App\Models\Order::DELIVERY_METHODS[$order->delivery_method] ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-black">{{ $order->estimated_completion_at ? $order->estimated_completion_at->format('d M Y') : '-' }}</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $order->maxEstimatedDays() }} hari</p>
                                </td>
                                <td class="px-5 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-4"><x-payment-badge :status="$order->payment_status" /></td>
                                <td class="px-5 py-4 font-black">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        @if($order->payment_status === 'pending')
                                            <form action="{{ route('admin.orders.verify-payment', $order) }}" method="POST">
                                                @csrf
                                                <button class="rounded-lg p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-400/10" aria-label="Verifikasi pembayaran">
                                                    <i data-lucide="badge-check" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10" aria-label="Detail">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg p-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-400/10" aria-label="Hapus">
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-10 text-center text-slate-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-4 dark:border-white/10">{{ $orders->links() }}</div>
        </div>

        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4">
            <div @click.outside="open = false" class="max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white p-6 shadow-soft dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-black">Tambah Pesanan</h2>
                    <button type="button" @click="open = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Tutup">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                @if(isset($errors) && $errors->any())
                    <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-bold text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-100">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5">
                    @csrf

                    <div class="grid gap-4 lg:grid-cols-[1.2fr_.8fr]">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-black">Pelanggan</p>
                                    <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">Pilih data lama atau buat pelanggan baru untuk pesanan offline.</p>
                                </div>
                                <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 dark:border-white/10 dark:bg-slate-950">
                                    <button type="button" @click="form.customerMode = 'existing'" class="rounded-lg px-3 py-2 text-xs font-black transition" :class="form.customerMode === 'existing' ? 'bg-slate-950 text-white dark:bg-brand-500' : 'text-slate-500 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white'">
                                        Pelanggan lama
                                    </button>
                                    <button type="button" @click="form.customerMode = 'new'" class="rounded-lg px-3 py-2 text-xs font-black transition" :class="form.customerMode === 'new' ? 'bg-slate-950 text-white dark:bg-brand-500' : 'text-slate-500 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white'">
                                        Pelanggan baru
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="customer_mode" :value="form.customerMode">

                            <div x-cloak x-show="form.customerMode === 'existing'" x-transition class="mt-4">
                                <select name="user_id" :required="form.customerMode === 'existing'" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                    <option value="">Pilih pelanggan</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" @selected(old('user_id') == $customer->id)>{{ $customer->name }} - {{ $customer->phone ?? 'Tanpa nomor' }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div x-cloak x-show="form.customerMode === 'new'" x-transition class="mt-4 grid gap-3 sm:grid-cols-2">
                                <label class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Nama pelanggan
                                    <input name="customer_name" value="{{ old('customer_name') }}" :required="form.customerMode === 'new'" placeholder="Contoh: Raka Putra" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm normal-case outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                </label>
                                <label class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Nomor WhatsApp
                                    <input name="customer_phone" value="{{ old('customer_phone') }}" placeholder="Contoh: 081234567890" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm normal-case outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                </label>
                                <label class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Email opsional
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="Boleh dikosongkan" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm normal-case outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                </label>
                                <label class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Alamat opsional
                                    <input name="customer_address" value="{{ old('customer_address') }}" placeholder="Alamat pelanggan" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm normal-case outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                </label>
                            </div>
                        </div>

                        <label class="text-sm font-bold">Layanan
                            <select required name="service_id" x-model="form.serviceId" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                <option value="">Pilih layanan</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }} - {{ $service->estimated_days }} hari</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div x-show="selectedService" x-transition class="rounded-xl bg-slate-50 p-4 dark:bg-white/5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Layanan dipilih</p>
                                <p class="mt-1 text-lg font-black" x-text="selectedService?.name"></p>
                                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300" x-text="selectedService?.description"></p>
                            </div>
                            <div class="shrink-0 rounded-xl border border-cyan-100 bg-cyan-50 px-4 py-3 text-right dark:border-cyan-400/20 dark:bg-cyan-400/10">
                                <p class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Harga</p>
                                <p class="mt-1 text-xl font-black text-brand-700 dark:text-cyan-100" x-text="formatPrice(selectedService?.price || 0)"></p>
                                <p class="mt-1 text-xs font-bold text-brand-700 dark:text-cyan-100" x-text="`${selectedService?.estimated_days || 3} hari pengerjaan`"></p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-[.8fr_1.2fr]">
                        <div>
                            <label class="text-sm font-black">Jumlah pasang sepatu</label>
                            <div class="mt-2 flex h-12 items-center overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-white/10 dark:bg-slate-950">
                                <button type="button" @click="decrease()" class="flex h-full w-12 items-center justify-center text-slate-600 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/10" aria-label="Kurangi jumlah">
                                    <i data-lucide="minus" class="h-4 w-4"></i>
                                </button>
                                <input required type="number" name="quantity" min="1" max="20" x-model.number="form.quantity" @input="normalizeQuantity()" class="h-full min-w-0 flex-1 border-0 bg-transparent text-center text-lg font-black outline-none focus:ring-0">
                                <button type="button" @click="increase()" class="flex h-full w-12 items-center justify-center text-slate-600 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-white/10" aria-label="Tambah jumlah">
                                    <i data-lucide="plus" class="h-4 w-4"></i>
                                </button>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-400">Maksimal 20 pasang per transaksi.</p>
                        </div>

                        <div class="rounded-xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-400/20 dark:bg-cyan-400/10">
                            <div class="flex items-center justify-between gap-4">
                                <p class="text-sm font-black text-slate-600 dark:text-slate-200">Estimasi total</p>
                                <p class="text-2xl font-black text-brand-700 dark:text-cyan-100" x-text="formatPrice(totalPrice())"></p>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-300">
                                Total dihitung dari harga layanan dikali jumlah pasang sepatu.
                            </p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-black">Metode penyerahan sepatu</p>
                        <input type="hidden" name="delivery_method" :value="form.deliveryMethod">
                        <div class="mt-2 grid gap-3 sm:grid-cols-2">
                            <button type="button" @click="form.deliveryMethod = 'pickup'" class="rounded-xl border p-4 text-left transition" :class="form.deliveryMethod === 'pickup' ? 'border-brand-500 bg-cyan-50 ring-4 ring-cyan-100 dark:bg-cyan-400/10 dark:ring-cyan-400/10' : 'border-slate-200 bg-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950'">
                                <span class="flex items-center gap-2 text-sm font-black">
                                    <i data-lucide="home" class="h-4 w-4"></i>
                                    Pick up
                                </span>
                                <span class="mt-2 block text-xs font-semibold leading-5 text-slate-500 dark:text-slate-400">Barang diambil di rumah pelanggan.</span>
                            </button>
                            <button type="button" @click="form.deliveryMethod = 'drop_point'" class="rounded-xl border p-4 text-left transition" :class="form.deliveryMethod === 'drop_point' ? 'border-brand-500 bg-cyan-50 ring-4 ring-cyan-100 dark:bg-cyan-400/10 dark:ring-cyan-400/10' : 'border-slate-200 bg-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950'">
                                <span class="flex items-center gap-2 text-sm font-black">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                    Drop point
                                </span>
                                <span class="mt-2 block text-xs font-semibold leading-5 text-slate-500 dark:text-slate-400">Sepatu diantar ke titik drop point.</span>
                            </button>
                        </div>

                        <div x-show="form.deliveryMethod === 'pickup'" x-transition class="mt-4 rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="text-sm font-black">Alamat pick up</p>
                                    <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">Isi alamat rumah atau gunakan link lokasi dari maps.</p>
                                </div>
                                <button type="button" @click="useCurrentLocation()" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-black hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/10">
                                    <i data-lucide="crosshair" class="h-4 w-4"></i>
                                    Lokasi saya
                                </button>
                            </div>
                            <textarea name="pickup_address" rows="3" placeholder="Contoh: Jl. Imam Bonjol No. 10, Semarang, pagar warna hitam." class="mt-4 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-900">{{ old('pickup_address') }}</textarea>
                            <input name="pickup_location_url" x-model="form.pickupLocationUrl" type="url" placeholder="Opsional: paste link Google Maps / hasil lokasi saya" class="mt-3 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-900">
                        </div>

                        <div x-show="form.deliveryMethod === 'drop_point'" x-transition class="mt-4 rounded-xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-400/20 dark:bg-cyan-400/10">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 dark:bg-slate-950 dark:text-cyan-100">
                                    <i data-lucide="map-pinned" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <p class="text-sm font-black">{{ \App\Models\Order::DROP_POINT_NAME }}</p>
                                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ \App\Models\Order::DROP_POINT_ADDRESS }}</p>
                                    <a href="https://www.google.com/maps/search/?api=1&query=Mawish%20Coffee%20Jl.%20K.H.%20Wahid%20Hasyim%20No.2A%20Semarang" target="_blank" class="mt-3 inline-flex items-center gap-2 text-xs font-black text-brand-700 dark:text-cyan-100">
                                        <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                                        Buka Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <label class="block text-sm font-black">Deskripsi sepatu yang dicucikan
                        <textarea required name="shoe_description" rows="4" maxlength="1000" placeholder="Contoh: 2 pasang sneakers putih, noda di midsole, outsole kotor, bagian insole berbau." class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">{{ old('shoe_description') }}</textarea>
                    </label>

                    <div>
                        <label class="block text-sm font-black">Upload foto sepatu
                            <input type="file" name="shoe_photo" accept="image/jpeg,image/png,image/webp" @change="previewPhoto($event)" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 bg-white px-3 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-sm file:font-black file:text-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950 dark:file:bg-brand-500">
                        </label>
                        <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-400">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</p>

                        <template x-if="photoPreview">
                            <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-white/10 dark:bg-white/5">
                                <img :src="photoPreview" alt="Preview foto sepatu" class="h-52 w-full object-cover">
                            </div>
                        </template>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold">Status pesanan
                            <select name="status" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                @foreach($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', 'pending') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm font-bold">Status pembayaran
                            <select name="payment_status" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                                <option value="pending" @selected(old('payment_status', 'pending') === 'pending')>Pending</option>
                                <option value="paid" @selected(old('payment_status') === 'paid')>Paid</option>
                            </select>
                        </label>
                    </div>

                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan Pesanan - <span x-text="formatPrice(totalPrice())"></span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function adminOrderForm(services, initialOpen = false, initialForm = {}) {
            return {
                open: initialOpen,
                services,
                photoPreview: null,
                form: {
                    customerMode: initialForm.customerMode || 'existing',
                    serviceId: initialForm.serviceId || '',
                    quantity: Number(initialForm.quantity || 1),
                    deliveryMethod: initialForm.deliveryMethod || 'drop_point',
                    pickupLocationUrl: initialForm.pickupLocationUrl || '',
                },
                get selectedService() {
                    return this.services.find(service => String(service.id) === String(this.form.serviceId)) || null;
                },
                increase() {
                    this.form.quantity = Math.min(20, Number(this.form.quantity || 1) + 1);
                },
                decrease() {
                    this.form.quantity = Math.max(1, Number(this.form.quantity || 1) - 1);
                },
                normalizeQuantity() {
                    const parsed = Number(this.form.quantity || 1);
                    this.form.quantity = Math.min(20, Math.max(1, parsed));
                },
                totalPrice() {
                    return Number(this.selectedService?.price || 0) * Number(this.form.quantity || 1);
                },
                previewPhoto(event) {
                    const file = event.target.files[0];
                    this.photoPreview = file ? URL.createObjectURL(file) : null;
                },
                useCurrentLocation() {
                    if (!navigator.geolocation) {
                        window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Browser tidak mendukung geolocation.', type: 'error' } }));
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        position => {
                            const { latitude, longitude } = position.coords;
                            this.form.pickupLocationUrl = `https://www.google.com/maps?q=${latitude},${longitude}`;
                            window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Lokasi berhasil dimasukkan.' } }));
                        },
                        () => window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Izin lokasi ditolak. Isi alamat secara manual.', type: 'error' } })),
                    );
                },
                formatPrice(value) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value || 0);
                },
            };
        }
    </script>
@endpush
