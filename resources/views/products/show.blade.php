@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">{{ $product->name }}</h1>
            <p class="mt-1 text-sm tabular-nums text-slate-600 dark:text-slate-400">SKU: {{ $product->sku }} | Kategori: {{ $product->category?->name ?? '-' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('products.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                Kembali
            </a>
            @if(auth()->user()->hasRole('admin', 'manajer_gudang'))
                <a href="{{ route('products.edit', $product) }}" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                    Ubah Produk
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-4 rounded-lg border border-slate-200 bg-white p-5 lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-4">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Informasi Produk</h2>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="80" height="80" class="h-20 w-20 rounded-md border border-slate-200 object-cover dark:border-slate-700">
                @endif
            </div>
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">Supplier</dt>
                    <dd class="mt-0.5 font-medium text-slate-900 dark:text-slate-100">{{ $product->supplier?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">Stok Tersedia / Minimum</dt>
                    <dd class="mt-0.5 font-semibold tabular-nums text-slate-900 dark:text-slate-100">
                        {{ $product->current_stock }} / {{ $product->minimum_stock }} unit
                        @if($product->current_stock <= 0 && $product->zero_stock_since)
                            <span class="ml-1.5 text-xs font-normal text-red-700 dark:text-red-400">(Habis sejak {{ $product->zero_stock_since->format('d/m/Y') }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">Harga Beli</dt>
                    <dd class="mt-0.5 font-medium tabular-nums text-slate-900 dark:text-slate-100">Rp {{ number_format((float) $product->purchase_price, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500 dark:text-slate-400">Harga Jual</dt>
                    <dd class="mt-0.5 font-medium tabular-nums text-slate-900 dark:text-slate-100">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if($product->description)
                <div class="border-t border-slate-200 pt-4 dark:border-slate-800">
                    <h3 class="text-xs font-medium text-slate-500 dark:text-slate-400">Deskripsi</h3>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $product->description }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Atribut Produk</h2>
            @if($product->attributes->isEmpty())
                <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">Belum ada atribut tercatat untuk produk ini.</p>
            @else
                <dl class="mt-3 divide-y divide-slate-200 text-sm dark:divide-slate-800">
                    @foreach($product->attributes as $attr)
                        <div class="flex justify-between py-2">
                            <dt class="text-slate-600 dark:text-slate-400">{{ $attr->name }}</dt>
                            <dd class="font-medium text-slate-900 dark:text-slate-100">{{ $attr->value }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>
    </div>

    <section class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Riwayat Pergerakan Stok</h2>
        </div>
        @if($product->stockTransactions->isEmpty())
            <div class="p-6 text-sm text-slate-600 dark:text-slate-400">Belum ada transaksi stok untuk produk ini.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Petugas</th>
                            <th class="px-5 py-3">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($product->stockTransactions as $tx)
                            <tr>
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $tx->date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3">{{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums">{{ $tx->quantity }}</td>
                                <td class="px-5 py-3">{{ ucfirst($tx->status) }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $tx->user?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $tx->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
