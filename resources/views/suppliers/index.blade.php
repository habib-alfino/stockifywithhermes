@extends('layouts.app')

@section('title', 'Daftar Supplier')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Data Supplier</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Daftar pemasok barang dan informasi kontak resmi.</p>
        </div>
        @if(auth()->user()->isAdmin())
            <button type="button" data-modal-target="add-supplier-modal" data-modal-toggle="add-supplier-modal" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                Tambah Supplier
            </button>
        @endif
    </div>

    <form method="GET" action="{{ route('suppliers.index') }}" class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end dark:border-slate-800 dark:bg-slate-900">
        <div class="flex-1">
            <label for="sup_search" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Cari Supplier atau Email</label>
            <input id="sup_search" name="search" type="text" value="{{ $search ?? '' }}" placeholder="Nama supplier atau email..." class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>
        <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 dark:bg-teal-700 dark:hover:bg-teal-800">
            Cari
        </button>
    </form>

    <div class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        @if($suppliers->isEmpty())
            <div class="p-8 text-center text-sm text-slate-600 dark:text-slate-400">
                Belum ada supplier terdaftar.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Nama Supplier</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Telepon</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Alamat</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-5 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($suppliers as $supplier)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $supplier->name }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $supplier->category?->name ?? '-' }}</td>
                                <td class="px-5 py-3 tabular-nums text-slate-600 dark:text-slate-400">{{ $supplier->phone ?: '-' }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $supplier->email ?: '-' }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $supplier->address ?: '-' }}</td>
                                @if(auth()->user()->isAdmin())
                                    <td class="px-5 py-3 text-right">
                                        <div class="inline-flex items-center gap-3">
                                            <button type="button" data-modal-target="edit-sup-{{ $supplier->id }}" data-modal-toggle="edit-sup-{{ $supplier->id }}" class="text-xs font-medium text-amber-700 hover:underline dark:text-amber-400">Ubah</button>
                                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier {{ $supplier->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>

                            @if(auth()->user()->isAdmin())
                                <div id="edit-sup-{{ $supplier->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
                                    <div class="relative max-h-full w-full max-w-lg p-4">
                                        <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
                                            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                                                <h2 class="text-base font-semibold">Ubah Supplier</h2>
                                                <button type="button" data-modal-hide="edit-sup-{{ $supplier->id }}" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-4 p-5">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <label for="sup_name_{{ $supplier->id }}" class="mb-1 block text-sm font-medium">Nama Supplier</label>
                                                    <input id="sup_name_{{ $supplier->id }}" name="name" type="text" required value="{{ $supplier->name }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                                </div>
                                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                                    <div>
                                                        <label for="sup_phone_{{ $supplier->id }}" class="mb-1 block text-sm font-medium">Telepon</label>
                                                        <input id="sup_phone_{{ $supplier->id }}" name="phone" type="text" value="{{ $supplier->phone }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                                    </div>
                                                    <div>
                                                        <label for="sup_email_{{ $supplier->id }}" class="mb-1 block text-sm font-medium">Email</label>
                                                        <input id="sup_email_{{ $supplier->id }}" name="email" type="email" value="{{ $supplier->email }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label for="sup_cat_{{ $supplier->id }}" class="mb-1 block text-sm font-medium">Kategori Utama</label>
                                                    <select id="sup_cat_{{ $supplier->id }}" name="category_id" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                                        <option value="">Umum</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->id }}" @selected($supplier->category_id == $category->id)>{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label for="sup_addr_{{ $supplier->id }}" class="mb-1 block text-sm font-medium">Alamat</label>
                                                    <textarea id="sup_addr_{{ $supplier->id }}" name="address" rows="2" class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ $supplier->address }}</textarea>
                                                </div>
                                                <div class="flex justify-end gap-2">
                                                    <button type="button" data-modal-hide="edit-sup-{{ $supplier->id }}" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                                                    <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $suppliers->links() }}</div>
        @endif
    </div>
</div>

@if(auth()->user()->isAdmin())
<div id="add-supplier-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
    <div class="relative max-h-full w-full max-w-lg p-4">
        <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-base font-semibold">Tambah Supplier Baru</h2>
                <button type="button" data-modal-hide="add-supplier-modal" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="new_sup_name" class="mb-1 block text-sm font-medium">Nama Supplier</label>
                    <input id="new_sup_name" name="name" type="text" required class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_sup_phone" class="mb-1 block text-sm font-medium">Telepon</label>
                        <input id="new_sup_phone" name="phone" type="text" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                    <div>
                        <label for="new_sup_email" class="mb-1 block text-sm font-medium">Email</label>
                        <input id="new_sup_email" name="email" type="email" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    </div>
                </div>
                <div>
                    <label for="new_sup_cat" class="mb-1 block text-sm font-medium">Kategori Utama</label>
                    <select id="new_sup_cat" name="category_id" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        <option value="">Umum</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="new_sup_addr" class="mb-1 block text-sm font-medium">Alamat</label>
                    <textarea id="new_sup_addr" name="address" rows="2" class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-hide="add-supplier-modal" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                    <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
