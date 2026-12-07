@extends('layouts.app', ['title' => 'Data Pelanggan'])

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="customerPage()">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase text-brand-700 dark:text-cyan-200">Admin</p>
                <h1 class="mt-2 text-3xl font-black tracking-normal">Data Pelanggan</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Kelola akun pelanggan dan informasi kontak.</p>
            </div>
            <button type="button" @click="create()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-glow transition hover:-translate-y-1 hover:bg-brand-700 dark:bg-brand-500">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                Tambah Pelanggan
            </button>
        </div>

        <form method="GET" class="mt-8 flex flex-col gap-3 rounded-xl border border-white/70 bg-white/85 p-4 shadow-soft dark:border-white/10 dark:bg-white/10 sm:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau telepon" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950 dark:focus:ring-cyan-400/10">
            </div>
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
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Kontak</th>
                            <th class="px-5 py-3">Alamat</th>
                            <th class="px-5 py-3">Pesanan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-cyan-50/60 dark:hover:bg-white/5">
                                <td class="px-5 py-4">
                                    <p class="font-black">{{ $customer->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $customer->email }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $customer->phone ?? '-' }}</td>
                                <td class="max-w-xs px-5 py-4 text-slate-600 dark:text-slate-300">{{ $customer->address ?? '-' }}</td>
                                <td class="px-5 py-4 font-black">{{ $customer->orders_count }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="edit(@js($customer))" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/10" aria-label="Edit">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </button>
                                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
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
                                <td colspan="5" class="px-5 py-10 text-center text-slate-500">Tidak ada data pelanggan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-4 dark:border-white/10">{{ $customers->links() }}</div>
        </div>

        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4">
            <div @click.outside="open = false" class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-soft dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-black" x-text="mode === 'create' ? 'Tambah Pelanggan' : 'Edit Pelanggan'"></h2>
                    <button type="button" @click="open = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-white/10" aria-label="Tutup">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                <form method="POST" :action="action" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'edit' ? 'PUT' : 'POST'">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold">Nama
                            <input required name="name" x-model="form.name" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                        <label class="text-sm font-bold">Email
                            <input required type="email" name="email" x-model="form.email" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="text-sm font-bold">Password
                            <input :required="mode === 'create'" type="password" name="password" minlength="8" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                        <label class="text-sm font-bold">Telepon
                            <input name="phone" x-model="form.phone" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950">
                        </label>
                    </div>
                    <label class="block text-sm font-bold">Alamat
                        <textarea name="address" x-model="form.address" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-cyan-100 dark:border-white/10 dark:bg-slate-950"></textarea>
                    </label>
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-black text-white hover:bg-brand-700 dark:bg-brand-500">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function customerPage() {
            const base = @json(url('/admin/customers'));

            return {
                open: false,
                mode: 'create',
                action: base,
                form: { name: '', email: '', phone: '', address: '' },
                create() {
                    this.mode = 'create';
                    this.action = base;
                    this.form = { name: '', email: '', phone: '', address: '' };
                    this.open = true;
                },
                edit(customer) {
                    this.mode = 'edit';
                    this.action = `${base}/${customer.id}`;
                    this.form = {
                        name: customer.name || '',
                        email: customer.email || '',
                        phone: customer.phone || '',
                        address: customer.address || '',
                    };
                    this.open = true;
                },
            };
        }
    </script>
@endpush
