@php
    $whatsappNumber = config('services.contact.whatsapp_number', '6281200000000');
    $whatsappDisplay = config('services.contact.whatsapp_display', '081200000000');
@endphp

<section {{ $attributes->merge(['class' => 'mt-12']) }}>
    <div class="rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
        <div class="grid gap-6 lg:grid-cols-[1fr_1.25fr] lg:items-center">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Tentang kami</p>
                <h2 class="mt-2 text-2xl font-black tracking-normal">OneShoesOneClean</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 dark:text-slate-300">
                    OneShoesOneClean adalah layanan laundry sepatu digital yang membantu pelanggan melakukan pemesanan, pembayaran, dan tracking pesanan secara online.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-soft dark:border-white/10 dark:bg-slate-950/40">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                        <i data-lucide="phone" class="h-5 w-5"></i>
                    </span>
                    <span>
                        <span class="block text-sm font-black">WhatsApp</span>
                        <span class="mt-1 block text-sm text-slate-600 dark:text-slate-300">{{ $whatsappDisplay }}</span>
                    </span>
                </a>

                <a href="https://www.instagram.com/oneshoes.oneclean/" target="_blank" rel="noopener noreferrer" class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-soft dark:border-white/10 dark:bg-slate-950/40">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[radial-gradient(circle_at_30%_105%,#feda75_0%,#fa7e1e_25%,#d62976_50%,#962fbf_75%,#4f5bd5_100%)] text-white shadow-sm">
                        <svg viewBox="0 0 32 32" aria-hidden="true" class="h-6 w-6">
                            <rect x="7" y="7" width="18" height="18" rx="5.5" fill="none" stroke="currentColor" stroke-width="3"/>
                            <circle cx="16" cy="16" r="5" fill="none" stroke="currentColor" stroke-width="3"/>
                            <circle cx="22" cy="10.5" r="1.8" fill="currentColor"/>
                        </svg>
                    </span>
                    <span>
                        <span class="block text-sm font-black">Instagram</span>
                        <span class="mt-1 block text-sm text-slate-600 dark:text-slate-300">@oneshoes.oneclean</span>
                    </span>
                </a>

                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-slate-950/40">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                        <i data-lucide="clock" class="h-5 w-5"></i>
                    </span>
                    <span>
                        <span class="block text-sm font-black">Jam buka</span>
                        <span class="mt-1 block text-sm text-slate-600 dark:text-slate-300">Senin - Minggu, 07.00 - 21.00</span>
                    </span>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query=Mawish%20Coffee%20Jl.%20K.H.%20Wahid%20Hasyim%20No.2A%20Kranggan%20Semarang%20Tengah%20Semarang" target="_blank" class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-soft dark:border-white/10 dark:bg-slate-950/40 sm:col-span-2">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">
                        <i data-lucide="map-pin" class="h-5 w-5"></i>
                    </span>
                    <span>
                        <span class="block text-sm font-black">Alamat</span>
                        <span class="mt-1 block text-sm leading-6 text-slate-600 dark:text-slate-300">Mawish Coffee, Jl. K.H. Wahid Hasyim No.2A, Kranggan, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50138</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
