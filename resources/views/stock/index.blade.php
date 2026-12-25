@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Transaksi Barang Masuk & Keluar</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Catat penerimaan, pengeluaran, dan konfirmasi transaksi gudang.</p>
        </div>
        <button
            type="button"
            data-modal-target="record-stock-modal"
            data-modal-toggle="record-stock-modal"
            class="inline-flex min-h-[44px] items-center rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-2xs hover:bg-amber-700"
        >
            Catat Transaksi
        </button>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('stock.index') }}" class="grid grid-cols-1 gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs sm:grid-cols-12 dark:border-slate-800 dark:bg-slate-900">
        <div class="sm:col-span-4">
            <label for="search" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Cari Produk</label>
            <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}" placeholder="Nama produk..." class="block min-h-[44px] w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>
        <div class="sm:col-span-3">
            <label for="type" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Jenis</label>
            <select id="type" name="type" class="block min-h-[44px] w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua</option>
                <option value="in" @selected(($filters['type'] ?? '') === 'in')>Barang Masuk</option>
                <option value="out" @selected(($filters['type'] ?? '') === 'out')>Barang Keluar</option>
            </select>
        </div>
        <div class="sm:col-span-3">
            <label for="status" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Status</label>
            <select id="status" name="status" class="block min-h-[44px] w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua</option>
                <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Completed</option>
                <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Cancelled</option>
            </select>
        </div>
        <div class="flex items-end sm:col-span-2">
            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 dark:bg-teal-700 dark:hover:bg-teal-800">
                Terapkan
            </button>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
        @if($transactions->isEmpty())
            <div class="p-8 text-center">
                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">Belum ada transaksi stok pada filter ini.</p>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">Ubah filter atau catat transaksi masuk/keluar baru.</p>
            </div>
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
                            <th class="px-5 py-3">Catatan</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($transactions as $tx)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $tx->date?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $tx->product?->name ?? 'Produk dihapus' }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tx->type === 'in' ? 'bg-teal-50 text-teal-800 ring-teal-600/20 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-500/30' : 'bg-slate-100 text-slate-800 ring-slate-500/20 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-600/30' }}">
                                        {{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums">{{ $tx->quantity }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $tx->status === 'completed' ? 'bg-emerald-50 text-emerald-800 ring-emerald-600/20 dark:bg-emerald-950/60 dark:text-emerald-300 dark:ring-emerald-500/30' : ($tx->status === 'pending' ? 'bg-amber-50 text-amber-800 ring-amber-600/20 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-500/30' : 'bg-red-50 text-red-800 ring-red-600/20 dark:bg-red-950/60 dark:text-red-300 dark:ring-red-500/30') }}">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $tx->user?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $tx->notes ?: '-' }}</td>
                                <td class="px-5 py-3 text-right">
                                    @if($tx->status === 'pending')
                                        <div class="inline-flex gap-2">
                                            <form method="POST" action="{{ route('stock.confirm', $tx) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs font-semibold text-teal-700 hover:underline dark:text-teal-400">Konfirmasi</button>
                                            </form>
                                            <form method="POST" action="{{ route('stock.cancel', $tx) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400">Batal</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Flowbite Modal: Catat Transaksi --}}
<div id="record-stock-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
    <div class="relative max-h-full w-full max-w-lg p-4">
        <div class="relative rounded-xl border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Catat Transaksi Stok</h2>
                <button type="button" data-modal-hide="record-stock-modal" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('stock.store') }}" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="modal_product_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Produk</label>
                    <select id="modal_product_id" name="product_id" required class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        <option value="">Pilih produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ $product->current_stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="modal_type" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Jenis Transaksi</label>
                        <select id="modal_type" name="type" required class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            <option value="in">Barang Masuk</option>
                            <option value="out">Barang Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label for="modal_quantity" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Jumlah Unit</label>
                        <input id="modal_quantity" name="quantity" type="number" min="1" required value="1" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="modal_date" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Tanggal</label>
                        <input id="modal_date" name="date" type="date" required value="{{ now()->toDateString() }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    </div>
                    <div>
                        <label for="modal_status" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Status Awal</label>
                        <select id="modal_status" name="status" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            <option value="completed">Langsung Selesai (Completed)</option>
                            <option value="pending">Perlu Konfirmasi Staff (Pending)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="modal_notes" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Catatan</label>
                    <textarea id="modal_notes" name="notes" rows="2" placeholder="Nomor surat jalan atau keterangan..." class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-modal-hide="record-stock-modal" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300">Batal</button>
                    <button type="submit" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
