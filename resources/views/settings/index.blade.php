@extends('layouts.app')

@section('title', 'Pengaturan Aplikasi')

@section('content')
<div class="mx-auto max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Pengaturan Umum</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Informasi identitas aplikasi dan gudang yang ditampilkan pada Stockify.</p>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @method('PUT')

        <div>
            <label for="app_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Nama Aplikasi</label>
            <input id="app_name" name="app_name" type="text" required value="{{ old('app_name', $settings['app_name'] ?? 'Stockify') }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>

        <div>
            <label for="warehouse_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Nama Gudang</label>
            <input id="warehouse_name" name="warehouse_name" type="text" required value="{{ old('warehouse_name', $settings['warehouse_name'] ?? '') }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="contact" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Nomor Kontak</label>
                <input id="contact" name="contact" type="text" value="{{ old('contact', $settings['contact'] ?? '') }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Email Operasional</label>
                <input id="email" name="email" type="email" value="{{ old('email', $settings['email'] ?? '') }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>
        </div>

        <div>
            <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Alamat Gudang</label>
            <textarea id="address" name="address" rows="2" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">{{ old('address', $settings['address'] ?? '') }}</textarea>
        </div>

        <div>
            <label for="app_info" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Keterangan Aplikasi</label>
            <textarea id="app_info" name="app_info" rows="2" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">{{ old('app_info', $settings['app_info'] ?? '') }}</textarea>
        </div>

        <div>
            <label for="logo" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">Logo Aplikasi (Opsional)</label>
            <input id="logo" name="logo" type="file" accept="image/*" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            @if(! empty($settings['logo']))
                <div class="mt-2 flex items-center gap-3">
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo aplikasi" width="40" height="40" class="h-10 w-10 rounded-md border border-slate-200 object-cover dark:border-slate-700">
                    <span class="text-xs text-slate-600 dark:text-slate-400">Logo aktif saat ini</span>
                </div>
            @endif
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-5 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
