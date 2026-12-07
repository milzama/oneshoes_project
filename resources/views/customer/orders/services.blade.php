@extends('layouts.app', ['title' => 'Pilih Layanan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="serviceCart()">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Pemesanan</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Pilih Layanan Laundry Sepatu</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Tambahkan beberapa layanan ke keranjang, lalu checkout sekali menggunakan QRIS.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="openCart()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                    <i data-lucide="shopping-cart" class="h-4 w-4"></i>
                    Keranjang
                    <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs" x-text="cart.length"></span>
                </button>
                <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-5 py-3 text-sm font-black text-slate-800 hover:bg-white dark:border-white/10 dark:bg-white/10 dark:text-white">
                    <i data-lucide="history" class="h-4 w-4"></i>
                    Riwayat
                </a>
            </div>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-bold text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="GET" class="mt-8 flex flex-col gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 sm:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari layanan" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </div>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Cari
            </button>
        </form>

        <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($services as $service)
                <article class="group overflow-hidden rounded-xl border border-white/70 bg-white/85 shadow-soft transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/10" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                    <div class="relative aspect-[4/5] bg-white">
                        @if($service->image_url)
                            <img src="{{ $service->image_url }}" alt="Gambar layanan {{ $service->name }}" class="h-full w-full object-contain p-2 transition duration-500 group-hover:scale-[1.02]">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-rose-50 to-cyan-50 text-brand-700 dark:from-white/10 dark:to-cyan-400/10 dark:text-cyan-100">
                                <i data-lucide="sparkles" class="h-10 w-10"></i>
                            </div>
                        @endif
                        <span class="absolute right-3 top-3 rounded-full bg-brand-600 px-3 py-1 text-xs font-black text-white shadow-sm ring-2 ring-white dark:bg-brand-500">
                            {{ $service->estimated_days }} hari
                        </span>
                    </div>
                    <div class="p-5">
                        <h2 class="text-xl font-black">{{ $service->name }}</h2>
                        <p class="mt-2 inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-1 text-xs font-black text-brand-700 ring-1 ring-rose-100 dark:bg-brand-500/15 dark:text-rose-100 dark:ring-brand-400/20">
                            <i data-lucide="clock-3" class="h-3.5 w-3.5"></i>
                            Estimasi selesai {{ $service->estimated_days }} hari
                        </p>
                        <p class="mt-3 min-h-20 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $service->description }}</p>
                        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-2xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                            <button type="button" @click="addToCart(@js($service))" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white transition hover:bg-brand-700 dark:bg-brand-500">
                                <i data-lucide="plus" class="h-4 w-4"></i>
                                Tambah
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                @foreach(range(1, 3) as $i)
                    <div class="rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10">
                        <div class="skeleton h-12 w-12 rounded-xl"></div>
                        <div class="skeleton mt-5 h-6 w-3/4 rounded"></div>
                        <div class="skeleton mt-4 h-20 rounded"></div>
                        <div class="skeleton mt-5 h-10 rounded"></div>
                    </div>
                @endforeach
            @endforelse
        </div>

        <div class="mt-6 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">{{ $services->links() }}</div>

        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4">
            <div @click.outside="open = false" class="max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-2xl bg-white p-6 shadow-soft dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-black">Keranjang Pesanan</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-300">Semua layanan di bawah ini akan masuk dalam satu kode pesanan dan satu QRIS.</p>
                    </div>
                    <button type="button" @click="open = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Tutup">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>

                <form action="{{ route('customer.orders.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5">
                    @csrf
                    <input type="hidden" name="delivery_method" :value="deliveryMethod">

                    <template x-for="(item, index) in cart" :key="item.id">
                        <div>
                            <input type="hidden" :name="`items[${index}][service_id]`" :value="item.id">
                            <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                        </div>
                    </template>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-sm font-black">Daftar layanan</p>
                                <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">Total maksimal 20 pasang sepatu per transaksi.</p>
                            </div>
                            <div class="rounded-xl bg-white px-4 py-3 text-right dark:bg-slate-950">
                                <p class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Total</p>
                                <p class="mt-1 text-2xl font-black text-brand-700 dark:text-cyan-100" x-text="formatPrice(totalPrice())"></p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3">
                            <template x-if="cart.length === 0">
                                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-slate-950 dark:text-slate-300">
                                    Keranjang masih kosong. Pilih minimal satu layanan.
                                </div>
                            </template>

                            <template x-for="item in cart" :key="item.id">
                                <div class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950 sm:grid-cols-[1fr_auto] sm:items-center">
                                    <div>
                                        <p class="font-black" x-text="item.name"></p>
                                        <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400" x-text="`${item.estimated_days || 3} hari pengerjaan`"></p>
                                        <p class="mt-2 text-sm font-black text-brand-700 dark:text-cyan-100" x-text="formatPrice(item.price)"></p>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                                        <div class="flex h-11 items-center overflow-hidden rounded-xl border border-slate-200 dark:border-white/10">
                                            <button type="button" @click="decreaseItem(item)" class="flex h-full w-10 items-center justify-center hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Kurangi jumlah">
                                                <i data-lucide="minus" class="h-4 w-4"></i>
                                            </button>
                                            <span class="w-12 text-center text-lg font-black" x-text="item.quantity"></span>
                                            <button type="button" @click="increaseItem(item)" class="flex h-full w-10 items-center justify-center hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Tambah jumlah">
                                                <i data-lucide="plus" class="h-4 w-4"></i>
                                            </button>
                                        </div>
                                        <button type="button" @click="removeItem(item.id)" class="rounded-lg p-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-400/10" aria-label="Hapus layanan">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950">
                            <p class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Jenis layanan</p>
                            <p class="mt-2 text-2xl font-black" x-text="cart.length"></p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950">
                            <p class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Jumlah sepatu</p>
                            <p class="mt-2 text-2xl font-black" x-text="`${totalQuantity()} pasang`"></p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950">
                            <p class="text-xs font-black uppercase text-slate-500 dark:text-slate-300">Estimasi</p>
                            <p class="mt-2 text-2xl font-black" x-text="`${maxEstimatedDays()} hari`"></p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-black">Metode penyerahan sepatu</p>
                        <div class="mt-2 grid gap-3 sm:grid-cols-2">
                            <button type="button" @click="deliveryMethod = 'pickup'" class="rounded-xl border p-4 text-left transition" :class="deliveryMethod === 'pickup' ? 'border-brand-500 bg-cyan-50 ring-4 ring-cyan-100 dark:bg-cyan-400/10 dark:ring-cyan-400/10' : 'border-slate-200 bg-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950'">
                                <span class="flex items-center gap-2 text-sm font-black">
                                    <i data-lucide="home" class="h-4 w-4"></i>
                                    Pick up
                                </span>
                                <span class="mt-2 block text-xs font-semibold leading-5 text-slate-500 dark:text-slate-400">Barang diambil di rumah pelanggan.</span>
                            </button>
                            <button type="button" @click="deliveryMethod = 'drop_point'" class="rounded-xl border p-4 text-left transition" :class="deliveryMethod === 'drop_point' ? 'border-brand-500 bg-cyan-50 ring-4 ring-cyan-100 dark:bg-cyan-400/10 dark:ring-cyan-400/10' : 'border-slate-200 bg-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950'">
                                <span class="flex items-center gap-2 text-sm font-black">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                    Drop point
                                </span>
                                <span class="mt-2 block text-xs font-semibold leading-5 text-slate-500 dark:text-slate-400">Sepatu diantar ke titik drop point.</span>
                            </button>
                        </div>

                        <div x-show="deliveryMethod === 'pickup'" x-transition class="mt-4 rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950">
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
                            <input name="pickup_location_url" x-model="pickupLocationUrl" type="url" placeholder="Opsional: paste link Google Maps / hasil lokasi saya" class="mt-3 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-900">
                        </div>

                        <div x-show="deliveryMethod === 'drop_point'" x-transition class="mt-4 rounded-xl border border-cyan-100 bg-cyan-50 p-4 dark:border-cyan-400/20 dark:bg-cyan-400/10">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-brand-700 dark:bg-slate-950 dark:text-cyan-100">
                                    <i data-lucide="map-pinned" class="h-5 w-5"></i>
                                </span>
                                <div>
                                    <p class="text-sm font-black" x-text="dropPointName"></p>
                                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300" x-text="dropPointAddress"></p>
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

                    <button :disabled="!canCheckout()" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50 dark:bg-brand-500">
                        <i data-lucide="scan-line" class="h-4 w-4"></i>
                        Checkout 1x QRIS - <span x-text="formatPrice(totalPrice())"></span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function serviceCart() {
            return {
                open: @js(isset($errors) && $errors->any()),
                cart: [],
                photoPreview: null,
                deliveryMethod: 'drop_point',
                pickupLocationUrl: '',
                dropPointName: @js(\App\Models\Order::DROP_POINT_NAME),
                dropPointAddress: @js(\App\Models\Order::DROP_POINT_ADDRESS),
                openCart() {
                    this.open = true;
                    this.$nextTick(() => window.lucide && lucide.createIcons());
                },
                addToCart(service) {
                    const existing = this.cart.find(item => Number(item.id) === Number(service.id));

                    if (existing) {
                        this.increaseItem(existing);
                    } else if (this.totalQuantity() < 20) {
                        this.cart.push({
                            id: service.id,
                            name: service.name,
                            description: service.description,
                            price: Number(service.price || 0),
                            estimated_days: Number(service.estimated_days || 3),
                            quantity: 1,
                        });
                    } else {
                        this.limitToast();
                    }

                    this.openCart();
                },
                increaseItem(item) {
                    if (this.totalQuantity() >= 20) {
                        this.limitToast();
                        return;
                    }

                    item.quantity = Math.min(20, Number(item.quantity || 1) + 1);
                },
                decreaseItem(item) {
                    if (Number(item.quantity || 1) <= 1) {
                        this.removeItem(item.id);
                        return;
                    }

                    item.quantity = Number(item.quantity || 1) - 1;
                },
                removeItem(id) {
                    this.cart = this.cart.filter(item => Number(item.id) !== Number(id));
                },
                totalQuantity() {
                    return this.cart.reduce((total, item) => total + Number(item.quantity || 0), 0);
                },
                totalPrice() {
                    return this.cart.reduce((total, item) => total + (Number(item.price || 0) * Number(item.quantity || 1)), 0);
                },
                maxEstimatedDays() {
                    if (this.cart.length === 0) {
                        return 0;
                    }

                    return Math.max(...this.cart.map(item => Number(item.estimated_days || 3)));
                },
                canCheckout() {
                    return this.cart.length > 0 && this.totalQuantity() <= 20;
                },
                limitToast() {
                    window.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Maksimal 20 pasang sepatu per transaksi.', type: 'error' } }));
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
                            this.pickupLocationUrl = `https://www.google.com/maps?q=${latitude},${longitude}`;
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
