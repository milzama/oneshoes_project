@extends('layouts.app', ['title' => 'OneShoesOneClean'])

@push('head')
    <style>
        .hero-visual {
            perspective: 1200px;
        }
        .hero-card-3d {
            transform-style: preserve-3d;
            animation: heroFloat 6s ease-in-out infinite;
            transition: transform .35s ease, box-shadow .35s ease;
            will-change: transform;
        }
        .hero-visual:hover .hero-card-3d {
            transform: rotateX(4deg) rotateY(-7deg) translateY(-8px);
            box-shadow: 0 32px 90px rgba(220, 38, 38, .34);
        }
        .hero-shoe-image {
            transform: translateZ(18px);
            transition: transform .35s ease, filter .35s ease;
        }
        .hero-visual:hover .hero-shoe-image {
            transform: translateZ(38px) scale(1.035);
            filter: saturate(1.08) contrast(1.04);
        }
        .hero-tracking-card {
            transform: translateZ(42px);
            animation: heroCardFloat 5.4s ease-in-out infinite;
        }
        .hero-shine {
            background: linear-gradient(115deg, transparent 34%, rgba(255, 255, 255, .34) 47%, transparent 60%);
            animation: heroShine 5.5s ease-in-out infinite;
            transform: translateX(-120%);
        }
        @keyframes heroFloat {
            0%, 100% { transform: translateY(0) rotateX(0) rotateY(0); }
            50% { transform: translateY(-12px) rotateX(1.5deg) rotateY(-2deg); }
        }
        @keyframes heroCardFloat {
            0%, 100% { transform: translateZ(42px) translateY(0); }
            50% { transform: translateZ(42px) translateY(-8px); }
        }
        @keyframes heroShine {
            0%, 28% { transform: translateX(-120%); opacity: 0; }
            42% { opacity: .8; }
            58%, 100% { transform: translateX(120%); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-card-3d,
            .hero-tracking-card,
            .hero-shine {
                animation: none;
            }
            .hero-visual:hover .hero-card-3d,
            .hero-visual:hover .hero-shoe-image {
                transform: none;
            }
        }
    </style>
@endpush

@section('content')
    <section class="mx-auto grid min-h-[calc(100vh-68px)] max-w-7xl items-center gap-10 px-4 py-10 sm:px-6 lg:grid-cols-[1.05fr_.95fr] lg:px-8">
        <div data-aos="fade-up">
            <p class="inline-flex items-center gap-2 rounded-full border border-cyan-200 bg-white/70 px-4 py-2 text-sm font-bold text-brand-700 shadow-sm dark:border-white/10 dark:bg-white/10 dark:text-cyan-100">
                <i data-lucide="zap" class="h-4 w-4"></i>
                Laundry sepatu UMKM berbasis web
            </p>
            <h1 class="mt-6 max-w-3xl text-4xl font-black leading-tight tracking-normal text-slate-950 dark:text-white sm:text-5xl lg:text-6xl">
                OneShoesOneClean
            </h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300">
                Pesan layanan cuci sepatu, bayar QRIS, dan pantau proses dari diterima sampai selesai dalam satu dashboard modern.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-6 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500 dark:hover:bg-brand-600">
                    <i data-lucide="shopping-bag" class="h-5 w-5"></i>
                    Mulai Pesan
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white/80 px-6 py-3 text-sm font-black text-slate-800 transition hover:-translate-y-1 hover:bg-white dark:border-white/10 dark:bg-white/10 dark:text-white">
                    <i data-lucide="log-in" class="h-5 w-5"></i>
                    Masuk Dashboard
                </a>
            </div>

            <div class="mt-10 grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-white/70 bg-white/80 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <p class="text-2xl font-black">4+</p>
                    <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-300">Status tracking</p>
                </div>
                <div class="rounded-xl border border-white/70 bg-white/80 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <p class="text-2xl font-black">QRIS</p>
                    <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-300">Pembayaran</p>
                </div>
                <div class="rounded-xl border border-white/70 bg-white/80 p-4 shadow-soft dark:border-white/10 dark:bg-white/10">
                    <p class="text-2xl font-black">CSV</p>
                    <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-300">Laporan</p>
                </div>
            </div>
        </div>

        <div class="hero-visual relative isolate" data-aos="zoom-in" data-aos-delay="120">
            <div class="absolute -inset-4 rounded-[2rem] bg-brand-500/20 blur-2xl dark:bg-brand-500/25"></div>
            <div class="hero-card-3d relative overflow-hidden rounded-2xl shadow-soft">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1100&q=85" alt="Sneakers bersih" class="hero-shoe-image aspect-[4/5] w-full object-cover lg:aspect-[5/6]">
                <span class="hero-shine pointer-events-none absolute inset-0"></span>
                <div class="hero-tracking-card absolute bottom-5 left-5 right-5 rounded-2xl border border-white/60 bg-white/90 p-5 shadow-soft backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/80">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-black">Tracking Pesanan</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">OSC-20260428-0001</p>
                        </div>
                        <x-status-badge status="cuci" />
                    </div>
                    <div class="mt-5">
                        <x-status-stepper status="cuci" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-white/60 bg-white/65 py-16 backdrop-blur dark:border-white/10 dark:bg-slate-950/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Semua layanan</p>
                    <h2 class="mt-2 text-3xl font-black tracking-normal">Paket laundry yang siap dipesan</h2>
                </div>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-sm font-black text-brand-700 dark:text-cyan-200">
                    Pesan sekarang
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                @forelse($services as $service)
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-soft dark:border-white/10 dark:bg-white/10" data-aos="fade-up" data-aos-delay="{{ $loop->index * 70 }}">
                        <div class="aspect-[4/5] bg-white dark:bg-white">
                            @if($service->image_url)
                                <img src="{{ $service->image_url }}" alt="Gambar layanan {{ $service->name }}" class="h-full w-full object-contain p-2">
                            @else
                                <div class="flex h-full items-center justify-center bg-gradient-to-br from-rose-50 to-cyan-50 text-brand-700 dark:from-white/10 dark:to-cyan-400/10 dark:text-cyan-100">
                                    <i data-lucide="brush" class="h-8 w-8"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-black">{{ $service->name }}</h3>
                            <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $service->description }}</p>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xl font-black text-brand-700 dark:text-cyan-100">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                                <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-black text-brand-700 dark:bg-cyan-400/15 dark:text-cyan-100">{{ $service->estimated_days }} hari</span>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach(range(1, 4) as $i)
                        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/10">
                            <div class="skeleton h-11 w-11 rounded-xl"></div>
                            <div class="skeleton mt-4 h-5 w-3/4 rounded"></div>
                            <div class="skeleton mt-3 h-16 rounded"></div>
                            <div class="skeleton mt-4 h-6 w-1/2 rounded"></div>
                        </div>
                    @endforeach
                @endforelse
            </div>

            <x-testimonial-gallery :testimonials="$testimonials" />

            <x-about-contact />
        </div>
    </section>
@endsection
