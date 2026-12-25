@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Creative Operational Hero Banner --}}
    <div class="animate-fade-up relative overflow-hidden rounded-2xl border border-slate-800/80 bg-gradient-to-br from-slate-900 via-slate-800 to-teal-900 p-6 text-white shadow-sm">
        <div class="pointer-events-none absolute -top-16 -right-16 h-52 w-52 rounded-full bg-teal-500/15 blur-2xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-44 w-44 rounded-full bg-amber-500/10 blur-2xl" aria-hidden="true"></div>

        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-medium text-teal-200 ring-1 ring-inset ring-white/15">
                        {{ auth()->user()->roleLabel() }}
                    </span>
                    <span class="text-xs text-slate-300">{{ now()->translatedFormat('l, d M Y') }}</span>
                </div>
                <h1 class="mt-2.5 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                    @if($role === 'staff_gudang')
                        Daftar Tugas Gudang
                    @elseif($role === 'manajer_gudang')
                        Ringkasan Operasional Gudang
                    @else
                        Dashboard Stok & Aktivitas
                    @endif
                </h1>
                <p class="mt-1 text-sm text-slate-300">
                    Pantau pergerakan stok, peringatan batas minimum, dan antrean gudang secara real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($role === 'admin')
                    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
                        <label for="dash_period" class="sr-only">Periode transaksi</label>
                        <select id="dash_period" name="period" onchange="this.form.submit()" class="min-h-[44px] rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-sm text-white backdrop-blur-xs hover:bg-white/15 focus:border-amber-400">
                            <option value="today" class="text-slate-900" @selected(($period ?? 'today') === 'today')>Hari Ini</option>
                            <option value="7d" class="text-slate-900" @selected(($period ?? '') === '7d')>7 Hari Terakhir</option>
                            <option value="30d" class="text-slate-900" @selected(($period ?? '') === '30d')>30 Hari Terakhir</option>
                        </select>
                    </form>
                @endif
                <a href="{{ route('stock.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-slate-950 shadow-xs hover:bg-amber-400">
                    Catat Transaksi Stok
                </a>
                @if(auth()->user()->hasRole('admin', 'manajer_gudang'))
                    <a href="{{ route('products.create') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20">
                        Tambah Produk
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- KPI Summary --}}
    <section aria-label="Ringkasan metrik stok" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('products.index') }}" class="animate-fade-up stagger-1 group relative overflow-hidden rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-150 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
            <div class="absolute inset-x-0 top-0 h-1 bg-slate-800 dark:bg-slate-600"></div>
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Total Produk Terdaftar</p>
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700 transition-colors group-hover:bg-slate-200/80 dark:bg-slate-800 dark:text-slate-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ number_format($total_products) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Total {{ number_format($total_stock_units) }} unit tersedia</p>
        </a>

        <a href="{{ route('products.index') }}" class="animate-fade-up stagger-2 group relative overflow-hidden rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-150 hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-700/70">
            <div class="absolute inset-x-0 top-0 h-1 {{ $low_stock_count > 0 ? 'bg-amber-500' : 'bg-teal-600' }}"></div>
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Stok Menipis / Habis</p>
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $low_stock_count > 0 ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-semibold tabular-nums {{ $low_stock_count > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-slate-50' }}">{{ number_format($low_stock_count) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Di bawah atau sama dengan stok minimum</p>
        </a>

        <a href="{{ route('stock.index', ['type' => 'in']) }}" class="animate-fade-up stagger-3 group relative overflow-hidden rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-150 hover:-translate-y-0.5 hover:border-teal-300 hover:shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-700/70">
            <div class="absolute inset-x-0 top-0 h-1 bg-teal-600"></div>
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Barang Masuk ({{ $period_label ?? 'Hari Ini' }})</p>
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-teal-700 dark:text-teal-400">+{{ number_format($today_in) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $pending_in->count() }} menunggu konfirmasi</p>
        </a>

        <a href="{{ route('stock.index', ['type' => 'out']) }}" class="animate-fade-up stagger-4 group relative overflow-hidden rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition-all duration-150 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-sm dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700">
            <div class="absolute inset-x-0 top-0 h-1 bg-slate-400 dark:bg-slate-500"></div>
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium text-slate-600 dark:text-slate-400">Barang Keluar ({{ $period_label ?? 'Hari Ini' }})</p>
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 text-3xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">-{{ number_format($today_out) }}</p>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $pending_out->count() }} perlu disiapkan</p>
        </a>
    </section>

    @if($role === 'staff_gudang')
        {{-- Staff Gudang: Actionable Pending Queues --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200/80 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Barang Masuk Perlu Diperiksa</h2>
                </div>
                @if($pending_in->isEmpty())
                    <div class="p-6 text-sm text-slate-600 dark:text-slate-400">
                        Tidak ada barang masuk berstatus pending saat ini.
                        <a href="{{ route('stock.index') }}" class="font-medium text-amber-700 underline dark:text-amber-400">Lihat riwayat transaksi</a>.
                    </div>
                @else
                    <div class="divide-y divide-slate-200/80 dark:divide-slate-800">
                        @foreach($pending_in as $tx)
                            <div class="flex flex-col gap-3 px-5 py-4 transition-colors hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-slate-800/30">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $tx->product?->name ?? 'Produk dihapus' }}</p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Jumlah: <span class="font-semibold tabular-nums">+{{ $tx->quantity }}</span> unit | Tanggal: {{ $tx->date?->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('stock.confirm', $tx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-teal-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">
                                            Konfirmasi Terima
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('stock.cancel', $tx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-300 px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-xl border border-slate-200/80 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Barang Keluar Perlu Disiapkan</h2>
                </div>
                @if($pending_out->isEmpty())
                    <div class="p-6 text-sm text-slate-600 dark:text-slate-400">
                        Tidak ada barang keluar berstatus pending saat ini.
                        <a href="{{ route('stock.index') }}" class="font-medium text-amber-700 underline dark:text-amber-400">Catat pengeluaran baru</a>.
                    </div>
                @else
                    <div class="divide-y divide-slate-200/80 dark:divide-slate-800">
                        @foreach($pending_out as $tx)
                            <div class="flex flex-col gap-3 px-5 py-4 transition-colors hover:bg-slate-50/70 sm:flex-row sm:items-center sm:justify-between dark:hover:bg-slate-800/30">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $tx->product?->name ?? 'Produk dihapus' }}</p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">
                                        Jumlah: <span class="font-semibold tabular-nums">-{{ $tx->quantity }}</span> unit | Tanggal: {{ $tx->date?->format('d/m/Y') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('stock.confirm', $tx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-amber-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-amber-700">
                                            Konfirmasi Kirim
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('stock.cancel', $tx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-300 px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    @else
        {{-- Admin & Manajer Gudang: Distribusi Stok & Peringatan Stok Menipis --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <section class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs lg:col-span-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Stok per Kategori</h2>
                <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Distribusi unit tersedia berdasarkan kategori produk.</p>

                @if(empty($chart_categories))
                    <p class="mt-6 text-sm text-slate-600 dark:text-slate-400">Belum ada produk berkategori untuk ditampilkan.</p>
                @else
                    @php $maxStock = max(1, collect($chart_categories)->max('stock')); @endphp
                    <div class="mt-5 space-y-3.5">
                        @foreach($chart_categories as $cat)
                            <div>
                                <div class="mb-1 flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $cat['name'] }} ({{ $cat['count'] }} SKU)</span>
                                    <span class="font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ number_format($cat['stock']) }} unit</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-teal-700 transition-all duration-300 dark:bg-teal-500" style="width: {{ min(100, round(($cat['stock'] / $maxStock) * 100)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs lg:col-span-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Peringatan Stok Menipis</h2>
                    <a href="{{ route('products.index') }}" class="text-xs font-semibold text-amber-700 hover:underline dark:text-amber-400">Semua Produk</a>
                </div>
                @if($low_stock_products->isEmpty())
                    <div class="p-6 text-sm text-slate-600 dark:text-slate-400">
                        Seluruh produk berada di atas batas stok minimum.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-slate-200/80 bg-slate-50/80 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                <tr>
                                    <th class="px-5 py-3">Produk</th>
                                    <th class="px-5 py-3">SKU</th>
                                    <th class="px-5 py-3 text-right">Stok</th>
                                    <th class="px-5 py-3 text-right">Minimum</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800">
                                @foreach($low_stock_products->take(6) as $product)
                                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                        <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">
                                            <a href="{{ route('products.show', $product) }}" class="hover:text-amber-700 hover:underline dark:hover:text-amber-400">{{ $product->name }}</a>
                                        </td>
                                        <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $product->sku }}</td>
                                        <td class="px-5 py-3 text-right font-semibold tabular-nums {{ $product->current_stock <= 0 ? 'text-red-700 dark:text-red-400' : 'text-amber-700 dark:text-amber-400' }}">
                                            {{ $product->current_stock }}
                                        </td>
                                        <td class="px-5 py-3 text-right tabular-nums text-slate-600 dark:text-slate-400">{{ $product->minimum_stock }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    @endif

    {{-- Recent Activity --}}
    <section class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Aktivitas Transaksi Terbaru</h2>
            <a href="{{ route('stock.index') }}" class="text-xs font-semibold text-amber-700 hover:underline dark:text-amber-400">Lihat Semua</a>
        </div>
        @if($recent_transactions->isEmpty())
            <div class="p-6 text-sm text-slate-600 dark:text-slate-400">
                Belum ada transaksi stok yang tercatat. Mulai dengan mencatat penerimaan atau pengeluaran barang.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200/80 bg-slate-50/80 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800">
                        @foreach($recent_transactions as $tx)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $tx->date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $tx->product?->name ?? 'Produk dihapus' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tx->type === 'in' ? 'bg-teal-50 text-teal-800 ring-teal-600/20 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-500/30' : 'bg-slate-100 text-slate-800 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-600/30' }}">
                                        {{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $tx->quantity }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tx->status === 'completed' ? 'bg-emerald-50 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-950/60 dark:text-emerald-300 dark:ring-emerald-500/30' : ($tx->status === 'pending' ? 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-500/30' : 'bg-red-50 text-red-800 ring-red-600/20 dark:bg-red-950/60 dark:text-red-300 dark:ring-red-500/30') }}">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $tx->user?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
