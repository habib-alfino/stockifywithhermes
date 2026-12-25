@extends('layouts.app')

@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">
            {{ $product->exists ? 'Ubah Data Produk' : 'Tambah Produk Baru' }}
        </h1>
        <a href="{{ route('products.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            Kembali
        </a>
    </div>

    <form
        method="POST"
        action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}"
        enctype="multipart/form-data"
        class="space-y-5 rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900"
    >
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Nama Produk</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $product->name) }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>

            <div>
                <label for="sku" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">SKU</label>
                <div class="flex gap-2">
                    <input id="sku" name="sku" type="text" @if($product->exists) required @endif value="{{ old('sku', $product->sku) }}" placeholder="{{ $product->exists ? '' : 'Kosongkan untuk otomatis' }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    @if(! $product->exists)
                        <button type="button" id="generate-sku-btn" class="inline-flex min-h-[44px] shrink-0 items-center rounded-md border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                            Buat SKU
                        </button>
                    @endif
                </div>
            </div>

            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Kategori</label>
                <select id="category_id" name="category_id" required class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="supplier_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Supplier</label>
                <select id="supplier_id" name="supplier_id" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    <option value="">Pilih supplier (opsional)</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="purchase_price" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Harga Beli (Rp)</label>
                <input id="purchase_price" name="purchase_price" type="number" step="0.01" min="0" required value="{{ old('purchase_price', $product->purchase_price ?? 0) }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>

            <div>
                <label for="selling_price" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Harga Jual (Rp)</label>
                <input id="selling_price" name="selling_price" type="number" step="0.01" min="0" required value="{{ old('selling_price', $product->selling_price ?? 0) }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>

            <div>
                <label for="minimum_stock" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Stok Minimum</label>
                <input id="minimum_stock" name="minimum_stock" type="number" min="0" required value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>

            @if(! $product->exists)
                <div>
                    <label for="initial_stock" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Stok Awal</label>
                    <input id="initial_stock" name="initial_stock" type="number" min="0" value="{{ old('initial_stock', 0) }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm tabular-nums text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>
            @endif
        </div>

        <div>
            <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Gambar Produk (Opsional)</label>
            <input id="image" name="image" type="file" accept="image/*" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            @if($product->image)
                <div class="mt-2 flex items-center gap-3">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="64" height="64" class="h-16 w-16 rounded-md border border-slate-200 object-cover dark:border-slate-700">
                    <span class="text-xs text-slate-600 dark:text-slate-400">Gambar tersimpan saat ini</span>
                </div>
            @endif
        </div>

        <div>
            <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Atribut Produk --}}
        <div class="border-t border-slate-200 pt-4 dark:border-slate-800">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Atribut Produk (Opsional)</h2>
            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">Contoh: Warna = Hitam, Ukuran = 14 inch, Berat = 1.5 kg.</p>

            @php
                $existingAttrs = old('attributes', $product->attributes->map(fn ($a) => ['name' => $a->name, 'value' => $a->value])->toArray());
                while (count($existingAttrs) < 3) {
                    $existingAttrs[] = ['name' => '', 'value' => ''];
                }
            @endphp
            <div class="mt-3 space-y-2.5">
                @foreach($existingAttrs as $i => $attr)
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <div>
                            <label for="attr_name_{{ $i }}" class="sr-only">Nama Atribut {{ $i + 1 }}</label>
                            <input id="attr_name_{{ $i }}" name="attributes[{{ $i }}][name]" type="text" value="{{ $attr['name'] ?? '' }}" placeholder="Nama atribut (mis. Warna)" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        </div>
                        <div>
                            <label for="attr_value_{{ $i }}" class="sr-only">Nilai Atribut {{ $i + 1 }}</label>
                            <input id="attr_value_{{ $i }}" name="attributes[{{ $i }}][value]" type="text" value="{{ $attr['value'] ?? '' }}" placeholder="Nilai atribut (mis. Hitam)" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
            <a href="{{ route('products.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-800 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                Batal
            </a>
            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-5 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                {{ $product->exists ? 'Simpan Perubahan' : 'Simpan Produk' }}
            </button>
        </div>
    </form>
</div>

@if(! $product->exists)
<script>
    document.getElementById('generate-sku-btn')?.addEventListener('click', () => {
        const nameVal = (document.getElementById('name')?.value || 'STK').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, 3) || 'STK';
        const suffix = String(Date.now()).slice(-5);
        const skuInput = document.getElementById('sku');
        if (skuInput) skuInput.value = nameVal + '-' + suffix;
    });
</script>
@endif
@endsection
