@extends('layouts.app', ['title' => 'Data Layanan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="servicePage()">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Data Layanan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Atur paket laundry sepatu, deskripsi, dan harga.</p>
            </div>
            <button type="button" @click="create()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Layanan
            </button>
        </div>

        <form method="GET" class="mt-8 flex flex-col gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 sm:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari layanan" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </div>
            <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                <i data-lucide="filter" class="h-4 w-4"></i>
                Filter
            </button>
        </form>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($services as $service)
                <article class="overflow-hidden rounded-xl border border-white/70 bg-white/85 shadow-soft transition hover:-translate-y-1 dark:border-white/10 dark:bg-white/10">
                    <div class="relative aspect-[4/5] bg-white dark:bg-white">
                        @if($service->image_url)
                            <img src="{{ $service->image_url }}" alt="Gambar layanan {{ $service->name }}" class="h-full w-full object-contain p-2">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-rose-50 to-cyan-50 text-brand-700 dark:from-white/10 dark:to-cyan-400/10 dark:text-cyan-100">
                                <i data-lucide="image-plus" class="h-10 w-10"></i>
                            </div>
                        @endif
                        <div class="absolute right-3 top-3 flex gap-2">
                            <button type="button" @click="edit(@js($service))" class="rounded-lg bg-white/90 p-2 text-slate-700 shadow-sm hover:bg-white dark:bg-slate-950/90 dark:text-slate-200 dark:hover:bg-slate-950" aria-label="Edit">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </button>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg bg-white/90 p-2 text-rose-600 shadow-sm hover:bg-rose-50 dark:bg-slate-950/90 dark:hover:bg-rose-400/10" aria-label="Hapus">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>
                        </div>
                        <span class="absolute bottom-3 left-3 rounded-full bg-brand-600 px-3 py-1 text-xs font-black text-white shadow-sm dark:bg-brand-500">{{ $service->estimated_days }} hari</span>
                    </div>
                    <div class="p-5">
                        <h2 class="text-xl font-black">{{ $service->name }}</h2>
                        <p class="mt-3 min-h-20 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $service->description }}</p>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-2xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600 dark:bg-white/10 dark:text-slate-200">{{ $service->orders_count }} order</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-white/70 bg-white/85 p-10 text-center shadow-soft dark:border-white/10 dark:bg-white/10 md:col-span-2 xl:col-span-3">
                    <p class="text-sm font-bold text-slate-500">Belum ada layanan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">{{ $services->links() }}</div>

        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4">
            <div @click.outside="open = false" class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-soft dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-black" x-text="mode === 'create' ? 'Tambah Layanan' : 'Edit Layanan'"></h2>
                    <button type="button" @click="open = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Tutup">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" :action="action" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <label class="block text-sm font-bold">Nama Layanan
                        <input required name="name" x-model="form.name" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                    </label>
                    <label class="block text-sm font-bold">Deskripsi
                        <textarea required name="description" x-model="form.description" rows="4" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950"></textarea>
                    </label>
                    <div>
                        <label class="block text-sm font-bold">Gambar penjelasan layanan
                            <input id="service-image-input" type="file" name="image" accept="image/jpeg,image/png,image/webp" @change="previewImage($event)" class="mt-2 w-full rounded-xl border border-dashed border-slate-300 bg-white px-3 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-slate-950 file:px-4 file:py-2 file:text-sm file:font-black file:text-white hover:border-brand-500 dark:border-white/10 dark:bg-slate-950 dark:file:bg-brand-500">
                        </label>
                        <p class="mt-2 text-xs font-semibold text-slate-500 dark:text-slate-400">Gunakan gambar JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
                        <template x-if="imagePreview">
                            <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-white/10 dark:bg-white/5">
                                <img :src="imagePreview" alt="Preview gambar layanan" class="aspect-[4/5] w-full bg-white object-contain p-2">
                            </div>
                        </template>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-bold">Harga
                            <input required type="number" min="0" name="price" x-model="form.price" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                        <label class="block text-sm font-bold">Estimasi selesai (hari)
                            <input required type="number" min="1" max="30" name="estimated_days" x-model="form.estimated_days" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                    </div>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan Layanan
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function servicePage() {
            const base = @json(url('/admin/services'));

            return {
                open: false,
                mode: 'create',
                action: base,
                imagePreview: null,
                form: { name: '', description: '', price: 0, estimated_days: 3 },
                create() {
                    this.mode = 'create';
                    this.action = base;
                    this.imagePreview = null;
                    this.form = { name: '', description: '', price: 0, estimated_days: 3 };
                    this.open = true;
                    this.resetImageInput();
                },
                edit(service) {
                    this.mode = 'edit';
                    this.action = `${base}/${service.id}`;
                    this.imagePreview = service.image_url || null;
                    this.form = {
                        name: service.name || '',
                        description: service.description || '',
                        price: parseInt(service.price || 0, 10),
                        estimated_days: parseInt(service.estimated_days || 3, 10),
                    };
                    this.open = true;
                    this.resetImageInput();
                },
                previewImage(event) {
                    const file = event.target.files[0];
                    this.imagePreview = file ? URL.createObjectURL(file) : this.imagePreview;
                },
                resetImageInput() {
                    this.$nextTick(() => {
                        const input = document.getElementById('service-image-input');
                        if (input) {
                            input.value = '';
                        }
                    });
                },
            };
        }
    </script>
@endpush
