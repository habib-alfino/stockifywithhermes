@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Manajemen Produk</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Daftar barang, SKU, harga, dan ketersediaan stok gudang.</p>
        </div>
        @if(auth()->user()->hasRole('admin', 'manajer_gudang'))
            <div class="flex flex-wrap gap-2">
                <button type="button" data-modal-target="import-product-modal" data-modal-toggle="import-product-modal" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-300/90 bg-white px-4 py-2 text-sm font-medium text-slate-800 shadow-2xs hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">
                    Import CSV
                </button>
                <a href="{{ route('products.export') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-slate-300/90 bg-white px-4 py-2 text-sm font-medium text-slate-800 shadow-2xs hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">
                    Export CSV
                </a>
                <a href="{{ route('products.create') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-2xs hover:bg-amber-700">
                    Tambah Produk
                </a>
            </div>
        @endif
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs sm:grid-cols-12 dark:border-slate-800 dark:bg-slate-900">
        <div class="sm:col-span-6">
            <label for="search" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Cari Nama atau SKU</label>
            <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" placeholder="Contoh: Laptop, SKU-001" class="block min-h-[44px] w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>
        <div class="sm:col-span-4">
            <label for="category_id" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Kategori</label>
            <select id="category_id" name="category_id" class="block min-h-[44px] w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2 sm:col-span-2">
            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 dark:bg-teal-700 dark:hover:bg-teal-800">
                Filter
            </button>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
        @if($products->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">Tidak ada produk yang ditemukan.</p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">Ubah kata kunci pencarian atau tambahkan produk baru ke gudang.</p>
                @if(auth()->user()->hasRole('admin', 'manajer_gudang'))
                    <a href="{{ route('products.create') }}" class="mt-4 inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                        Tambah Produk Pertama
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Nama Produk</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Supplier</th>
                            <th class="px-5 py-3 text-right">Harga Jual</th>
                            <th class="px-5 py-3 text-right">Stok</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($products as $product)
                            @php $status = $product->stockStatus(); @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $product->sku }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">
                                    <a href="{{ route('products.show', $product) }}" class="hover:underline">{{ $product->name }}</a>
                                </td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $product->category?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $product->supplier?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-right tabular-nums text-slate-900 dark:text-slate-100">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums text-slate-900 dark:text-slate-100">{{ $product->current_stock }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $status === 'aman' ? 'bg-teal-50 text-teal-800 ring-teal-600/20 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-500/30' : ($status === 'menipis' ? 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-500/30' : 'bg-red-50 text-red-800 ring-red-600/20 dark:bg-red-950/60 dark:text-red-300 dark:ring-red-500/30') }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-xs font-medium text-slate-700 hover:underline dark:text-slate-300">Detail</a>
                                        @if(auth()->user()->hasRole('admin', 'manajer_gudang'))
                                            <a href="{{ route('products.edit', $product) }}" class="text-xs font-medium text-amber-700 hover:underline dark:text-amber-400">Ubah</a>
                                        @endif
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

@if(auth()->user()->hasRole('admin', 'manajer_gudang'))
<div id="import-product-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
    <div class="relative max-h-full w-full max-w-md p-4">
        <div class="relative rounded-xl border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Import Data Produk (CSV)</h2>
                <button type="button" data-modal-hide="import-product-modal" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('products.import') }}" enctype="multipart/form-data" class="space-y-4 p-5">
                @csrf
                <p class="text-xs text-slate-600 dark:text-slate-400">
                    Urutan kolom CSV (baris pertama header): <code class="rounded bg-slate-100 px-1 py-0.5 dark:bg-slate-800">SKU, Nama, Kategori, Supplier, Stok Awal, Stok Min, Harga Beli, Harga Jual</code>.
                </p>
                <div>
                    <label for="import_file" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">File CSV</label>
                    <input id="import_file" name="file" type="file" accept=".csv,text/csv" required class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-hide="import-product-modal" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                    <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
