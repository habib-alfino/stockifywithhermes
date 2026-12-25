@extends('layouts.app')

@section('title', 'Kategori Produk')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Kategori Produk</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Kelola pengelompokan produk di gudang.</p>
        </div>
        <button type="button" data-modal-target="add-category-modal" data-modal-toggle="add-category-modal" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
            Tambah Kategori
        </button>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        @if($categories->isEmpty())
            <div class="p-8 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum ada kategori produk. Tambahkan kategori baru untuk mulai mengelompokkan produk.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Nama Kategori</th>
                            <th class="px-5 py-3">Deskripsi</th>
                            <th class="px-5 py-3 text-right">Jumlah Produk</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($categories as $category)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $category->name }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $category->description ?: '-' }}</td>
                                <td class="px-5 py-3 text-right tabular-nums text-slate-900 dark:text-slate-100">{{ $category->products_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <button type="button" data-modal-target="edit-cat-{{ $category->id }}" data-modal-toggle="edit-cat-{{ $category->id }}" class="text-xs font-medium text-amber-700 hover:underline dark:text-amber-400">Ubah</button>
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Edit Modal --}}
                            <div id="edit-cat-{{ $category->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
                                <div class="relative max-h-full w-full max-w-md p-4">
                                    <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
                                        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                                            <h2 class="text-base font-semibold">Ubah Kategori</h2>
                                            <button type="button" data-modal-hide="edit-cat-{{ $category->id }}" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4 p-5">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label for="cat_name_{{ $category->id }}" class="mb-1.5 block text-sm font-medium">Nama Kategori</label>
                                                <input id="cat_name_{{ $category->id }}" name="name" type="text" required value="{{ $category->name }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                            </div>
                                            <div>
                                                <label for="cat_desc_{{ $category->id }}" class="mb-1.5 block text-sm font-medium">Deskripsi</label>
                                                <textarea id="cat_desc_{{ $category->id }}" name="description" rows="2" class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ $category->description }}</textarea>
                                            </div>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" data-modal-hide="edit-cat-{{ $category->id }}" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                                                <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $categories->links() }}</div>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div id="add-category-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
    <div class="relative max-h-full w-full max-w-md p-4">
        <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-base font-semibold">Tambah Kategori Baru</h2>
                <button type="button" data-modal-hide="add-category-modal" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="new_cat_name" class="mb-1.5 block text-sm font-medium">Nama Kategori</label>
                    <input id="new_cat_name" name="name" type="text" required placeholder="Contoh: Elektronik" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label for="new_cat_desc" class="mb-1.5 block text-sm font-medium">Deskripsi</label>
                    <textarea id="new_cat_desc" name="description" rows="2" class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-hide="add-category-modal" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                    <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
