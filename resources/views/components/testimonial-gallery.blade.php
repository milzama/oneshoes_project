@props(['testimonials'])

<div class="mt-10">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Testimoni pelanggan</p>
            <h2 class="mt-2 text-2xl font-black tracking-normal">Hasil laundry dari pelanggan terbaru</h2>
        </div>
        <p class="text-sm font-bold text-slate-500 dark:text-slate-300">Foto terbaru tampil paling awal.</p>
    </div>

    @if($testimonials->isNotEmpty())
        <div class="mt-6 flex snap-x gap-4 overflow-x-auto pb-3 sm:grid sm:grid-cols-2 sm:overflow-visible sm:pb-0 lg:grid-cols-4">
            @foreach($testimonials as $testimonial)
                <article class="min-w-[15rem] snap-start overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-soft dark:border-white/10 dark:bg-white/10">
                    <img src="{{ asset($testimonial->image_path) }}" alt="Foto testimoni {{ $testimonial->customer_name ?: 'pelanggan' }}" class="aspect-[9/16] w-full bg-slate-100 object-cover dark:bg-slate-900">
                    @if($testimonial->customer_name || $testimonial->caption)
                        <div class="p-4">
                            <p class="text-sm font-black">{{ $testimonial->customer_name ?: 'Pelanggan OneShoesOneClean' }}</p>
                            @if($testimonial->caption)
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $testimonial->caption }}</p>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white/60 p-8 text-center dark:border-white/15 dark:bg-white/5">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                <i data-lucide="image-plus" class="h-6 w-6"></i>
            </div>
            <p class="mt-4 text-sm font-black">Belum ada foto testimoni.</p>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-300">Admin dapat menambahkan foto melalui menu Testimoni.</p>
        </div>
    @endif
</div>
