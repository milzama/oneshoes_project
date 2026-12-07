@extends('layouts.app', ['title' => 'Galeri Testimoni'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Galeri Testimoni</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Upload foto testimoni pelanggan. Foto terbaru otomatis tampil paling awal.</p>
            </div>
        </div>

        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 grid gap-4 rounded-xl border border-white/70 bg-white/85 p-5 shadow-soft dark:border-white/10 dark:bg-white/10 lg:grid-cols-[1fr_1fr_auto]">
            @csrf
            <label class="block text-sm font-bold">Foto testimoni
                <input required type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none file:mr-3 file:rounded-lg file:border-0 file:bg-slate-950 file:px-3 file:py-2 file:text-sm file:font-bold file:text-white focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950 dark:file:bg-brand-500">
            </label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-bold">Nama pelanggan
                    <input name="customer_name" value="{{ old('customer_name') }}" placeholder="Opsional" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                </label>
                <label class="block text-sm font-bold">Caption
                    <input name="caption" value="{{ old('caption') }}" placeholder="Contoh: Sepatu bersih, pelanggan puas" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                </label>
            </div>
            <div class="flex flex-col justify-end gap-3">
                <label class="inline-flex items-center gap-2 text-sm font-bold">
                    <input type="checkbox" name="is_visible" value="1" checked class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Tampilkan
                </label>
                <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                    <i data-lucide="upload" class="h-4 w-4"></i>
                    Upload
                </button>
            </div>
        </form>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($testimonials as $testimonial)
                <article class="overflow-hidden rounded-xl border border-white/70 bg-white/85 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <img src="{{ asset($testimonial->image_path) }}" alt="Foto testimoni {{ $testimonial->customer_name ?: 'pelanggan' }}" class="aspect-[9/16] w-full bg-slate-100 object-cover dark:bg-slate-900">
                    <div class="space-y-4 p-4">
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-black">{{ $testimonial->customer_name ?: 'Testimoni pelanggan' }}</p>
                                <span class="rounded-full px-2.5 py-1 text-xs font-black {{ $testimonial->is_visible ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-100' : 'bg-slate-100 text-slate-500 dark:bg-white/10 dark:text-slate-300' }}">
                                    {{ $testimonial->is_visible ? 'Tampil' : 'Draft' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $testimonial->created_at->format('d M Y H:i') }}</p>
                            @if($testimonial->caption)
                                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $testimonial->caption }}</p>
                            @endif
                        </div>

                        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <input name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" placeholder="Nama pelanggan" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                            <input name="caption" value="{{ old('caption', $testimonial->caption) }}" placeholder="Caption singkat" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs outline-none file:mr-2 file:rounded-lg file:border-0 file:bg-slate-100 file:px-2 file:py-1.5 file:text-xs file:font-bold file:text-slate-700 focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950 dark:file:bg-white/10 dark:file:text-slate-100">
                            <label class="inline-flex items-center gap-2 text-sm font-bold">
                                <input type="checkbox" name="is_visible" value="1" @checked($testimonial->is_visible) class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                Tampilkan di dashboard
                            </label>
                            <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-black text-white hover:bg-brand-700">
                                <i data-lucide="save" class="h-4 w-4"></i>
                                Simpan
                            </button>
                        </form>

                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus foto testimoni ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-black text-rose-600 hover:bg-rose-50 dark:border-rose-400/20 dark:hover:bg-rose-400/10">
                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-white/70 bg-white/85 p-10 text-center shadow-soft dark:border-white/10 dark:bg-white/10 sm:col-span-2 lg:col-span-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                        <i data-lucide="image-plus" class="h-6 w-6"></i>
                    </div>
                    <p class="mt-4 text-sm font-bold text-slate-500 dark:text-slate-300">Belum ada foto testimoni.</p>
                </div>
            @endforelse
        </div>

        @if($testimonials->hasPages())
            <div class="mt-6 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">{{ $testimonials->links() }}</div>
        @endif
    </section>
@endsection
