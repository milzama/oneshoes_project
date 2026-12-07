@extends('layouts.app', ['title' => 'Edit Profil'])

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div>
            <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Akun</p>
            <h1 class="mt-2 text-3xl font-black tracking-normal">Edit Profil</h1>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Lengkapi kontak agar admin mudah menghubungi Anda.</p>
        </div>

        <form action="{{ route('customer.profile.update') }}" method="POST" class="mt-8 space-y-5 rounded-xl border border-white/70 bg-white/85 p-6 shadow-soft dark:border-white/10 dark:bg-white/10">
            @csrf
            @method('PUT')
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold">Nama
                    <input required name="name" value="{{ old('name', $user->name) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                </label>
                <label class="text-sm font-bold">Email
                    <input required type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                </label>
            </div>
            <label class="block text-sm font-bold">Telepon
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
            </label>
            <label class="block text-sm font-bold">Alamat
                <textarea name="address" rows="4" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">{{ old('address', $user->address) }}</textarea>
            </label>
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="save" class="h-4 w-4"></i>
                Simpan Profil
            </button>
        </form>
    </section>
@endsection
