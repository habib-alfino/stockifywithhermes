@extends('layouts.app')

@section('title', 'Laporan Stok & Transaksi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Laporan Stockify</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Laporan stok barang, pergerakan masuk/keluar, dan aktivitas petugas.</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            Cetak Laporan
        </button>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-12 dark:border-slate-800 dark:bg-slate-900">
        <div class="sm:col-span-3">
            <label for="rep_cat" class="mb-1 block text-xs font-medium">Kategori Produk</label>
            <select id="rep_cat" name="category_id" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="rep_from" class="mb-1 block text-xs font-medium">Dari Tanggal</label>
            <input id="rep_from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="sm:col-span-3">
            <label for="rep_to" class="mb-1 block text-xs font-medium">Sampai Tanggal</label>
            <input id="rep_to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>
        <div class="flex items-end sm:col-span-3">
            <button type="submit" class="min-h-[44px] w-full rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Tampilkan Laporan</button>
        </div>
    </form>

    {{-- Laporan Stok Barang --}}
    <section class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">Laporan Stok Barang ({{ $products->count() }} Produk)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                    <tr>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3 text-right">Stok Tersedia</th>
                        <th class="px-5 py-3 text-right">Stok Minimum</th>
                        <th class="px-5 py-3">Kondisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach($products as $product)
                        <tr>
                            <td class="px-5 py-2.5 tabular-nums text-slate-600 dark:text-slate-400">{{ $product->sku }}</td>
                            <td class="px-5 py-2.5 font-medium">{{ $product->name }}</td>
                            <td class="px-5 py-2.5 text-slate-600 dark:text-slate-400">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-5 py-2.5 text-right font-semibold tabular-nums">{{ $product->current_stock }}</td>
                            <td class="px-5 py-2.5 text-right tabular-nums text-slate-600 dark:text-slate-400">{{ $product->minimum_stock }}</td>
                            <td class="px-5 py-2.5">{{ ucfirst($product->stockStatus()) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Laporan Transaksi --}}
    <section class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">Laporan Barang Masuk & Keluar</h2>
            <p class="text-xs tabular-nums text-slate-600 dark:text-slate-400">
                Total Masuk: <strong class="text-teal-700 dark:text-teal-400">+{{ number_format($total_in) }}</strong> |
                Total Keluar: <strong>-{{ number_format($total_out) }}</strong>
            </p>
        </div>
        @if($transactions->isEmpty())
            <div class="p-6 text-sm text-slate-600 dark:text-slate-400">Tidak ada transaksi pada rentang tanggal yang dipilih.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($transactions as $tx)
                            <tr>
                                <td class="px-5 py-2.5 tabular-nums text-slate-600 dark:text-slate-400">{{ $tx->date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-2.5 font-medium">{{ $tx->product?->name ?? '-' }}</td>
                                <td class="px-5 py-2.5">{{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                                <td class="px-5 py-2.5 text-right font-semibold tabular-nums">{{ $tx->quantity }}</td>
                                <td class="px-5 py-2.5">{{ ucfirst($tx->status) }}</td>
                                <td class="px-5 py-2.5 text-slate-600 dark:text-slate-400">{{ $tx->user?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if(auth()->user()->isAdmin())
    <section class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold">Laporan Aktivitas Pengguna</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Role</th>
                        <th class="px-5 py-3 text-right">Jumlah Transaksi Dicatat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach($user_activities as $ua)
                        <tr>
                            <td class="px-5 py-2.5 font-medium">{{ $ua->name }}</td>
                            <td class="px-5 py-2.5 text-slate-600 dark:text-slate-400">{{ $ua->roleLabel() }}</td>
                            <td class="px-5 py-2.5 text-right font-semibold tabular-nums">{{ $ua->stock_transactions_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif
</div>
@endsection
