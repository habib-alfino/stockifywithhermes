@extends('layouts.app')

@section('title', 'Stock Opname')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Stock Opname</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Sesuaikan stok sistem dengan hasil perhitungan fisik di gudang.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        @if($products->isEmpty())
            <div class="p-8 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum ada produk yang terdaftar untuk dilakukan stock opname.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3 text-right">Stok Sistem</th>
                            <th class="px-5 py-3">Stok Fisik Aktual</th>
                            <th class="px-5 py-3">Catatan</th>
                            <th class="px-5 py-3 text-right">Simpan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($products as $product)
                            <tr>
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $product->sku }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $product->name }}</td>
                                <td class="px-5 py-3 text-right font-semibold tabular-nums">{{ $product->current_stock }}</td>
                                <td class="px-5 py-3" colspan="3">
                                    <form method="POST" action="{{ route('stock.opname.store') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <label for="phys_{{ $product->id }}" class="sr-only">Stok fisik {{ $product->name }}</label>
                                        <input
                                            id="phys_{{ $product->id }}"
                                            name="physical_stock"
                                            type="number"
                                            min="0"
                                            required
                                            value="{{ $product->current_stock }}"
                                            data-system-stock="{{ $product->current_stock }}"
                                            data-diff-target="diff_{{ $product->id }}"
                                            class="opname-physical-input min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm tabular-nums sm:w-28 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                        >
                                        <span id="diff_{{ $product->id }}" class="inline-flex min-w-[78px] items-center justify-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium tabular-nums text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            Sesuai
                                        </span>
                                        <label for="note_{{ $product->id }}" class="sr-only">Catatan opname {{ $product->name }}</label>
                                        <input
                                            id="note_{{ $product->id }}"
                                            name="notes"
                                            type="text"
                                            placeholder="Catatan selisih (opsional)"
                                            class="min-h-[44px] flex-1 rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                        >
                                        <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-slate-800 px-4 py-1.5 text-xs font-semibold text-white hover:bg-slate-900 dark:bg-teal-700 dark:hover:bg-teal-800">
                                            Sesuaikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    document.querySelectorAll('.opname-physical-input').forEach((input) => {
        input.addEventListener('input', () => {
            const sys = parseInt(input.dataset.systemStock || '0', 10);
            const phys = parseInt(input.value || '0', 10);
            const badge = document.getElementById(input.dataset.diffTarget || '');
            if (!badge || Number.isNaN(phys)) return;
            const diff = phys - sys;
            if (diff === 0) {
                badge.textContent = 'Sesuai';
                badge.className = 'inline-flex min-w-[78px] items-center justify-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium tabular-nums text-slate-700 dark:bg-slate-800 dark:text-slate-300';
            } else if (diff > 0) {
                badge.textContent = '+' + diff + ' Masuk';
                badge.className = 'inline-flex min-w-[78px] items-center justify-center rounded-full bg-teal-100 px-2.5 py-1 text-xs font-medium tabular-nums text-teal-800 dark:bg-teal-950 dark:text-teal-300';
            } else {
                badge.textContent = diff + ' Keluar';
                badge.className = 'inline-flex min-w-[78px] items-center justify-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium tabular-nums text-amber-800 dark:bg-amber-950 dark:text-amber-300';
            }
        });
    });
</script>
@endsection
