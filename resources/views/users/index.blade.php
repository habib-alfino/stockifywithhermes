@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-50">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Kelola akun dan hak akses Admin, Manajer Gudang, serta Staff Gudang.</p>
        </div>
        <button type="button" data-modal-target="add-user-modal" data-modal-toggle="add-user-modal" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
            Tambah Pengguna
        </button>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="grid grid-cols-1 gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:grid-cols-12 dark:border-slate-800 dark:bg-slate-900">
        <div class="sm:col-span-6">
            <label for="user_search" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Cari Nama atau Email</label>
            <input id="user_search" name="search" type="text" value="{{ $search ?? '' }}" placeholder="Nama atau email..." class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
        </div>
        <div class="sm:col-span-4">
            <label for="user_role_filter" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Filter Role</label>
            <select id="user_role_filter" name="role" class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <option value="">Semua Role</option>
                <option value="admin" @selected(($roleFilter ?? '') === 'admin')>Admin</option>
                <option value="manajer_gudang" @selected(($roleFilter ?? '') === 'manajer_gudang')>Manajer Gudang</option>
                <option value="staff_gudang" @selected(($roleFilter ?? '') === 'staff_gudang')>Staff Gudang</option>
            </select>
        </div>
        <div class="flex items-end sm:col-span-2">
            <button type="submit" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-md bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 dark:bg-teal-700 dark:hover:bg-teal-800">
                Filter
            </button>
        </div>
    </form>

    <div class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        @if($users->isEmpty())
            <div class="p-8 text-center text-sm text-slate-600 dark:text-slate-400">Tidak ada pengguna ditemukan.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3 text-right">Total Transaksi</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach($users as $u)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $u->name }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $u->email }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-800 dark:bg-slate-800 dark:text-slate-200">
                                        {{ $u->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums text-slate-600 dark:text-slate-400">{{ $u->stock_transactions_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    <div class="inline-flex items-center gap-3">
                                        <button type="button" data-modal-target="edit-user-{{ $u->id }}" data-modal-toggle="edit-user-{{ $u->id }}" class="text-xs font-medium text-amber-700 hover:underline dark:text-amber-400">Ubah</button>
                                        @if(auth()->id() !== $u->id)
                                            <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-medium text-red-700 hover:underline dark:text-red-400">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <div id="edit-user-{{ $u->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
                                <div class="relative max-h-full w-full max-w-md p-4">
                                    <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
                                        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                                            <h2 class="text-base font-semibold">Ubah Pengguna</h2>
                                            <button type="button" data-modal-hide="edit-user-{{ $u->id }}" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <form method="POST" action="{{ route('users.update', $u) }}" class="space-y-4 p-5">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label for="u_name_{{ $u->id }}" class="mb-1 block text-sm font-medium">Nama</label>
                                                <input id="u_name_{{ $u->id }}" name="name" type="text" required value="{{ $u->name }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                            </div>
                                            <div>
                                                <label for="u_email_{{ $u->id }}" class="mb-1 block text-sm font-medium">Email</label>
                                                <input id="u_email_{{ $u->id }}" name="email" type="email" required value="{{ $u->email }}" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                            </div>
                                            <div>
                                                <label for="u_role_{{ $u->id }}" class="mb-1 block text-sm font-medium">Role</label>
                                                <select id="u_role_{{ $u->id }}" name="role" required class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                                    <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                                    <option value="manajer_gudang" @selected($u->role === 'manajer_gudang')>Manajer Gudang</option>
                                                    <option value="staff_gudang" @selected($u->role === 'staff_gudang')>Staff Gudang</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="u_pass_{{ $u->id }}" class="mb-1 block text-sm font-medium">Kata Sandi Baru (Opsional)</label>
                                                <input id="u_pass_{{ $u->id }}" name="password" type="password" placeholder="Kosongkan jika tidak diubah" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                                            </div>
                                            <div class="flex justify-end gap-2">
                                                <button type="button" data-modal-hide="edit-user-{{ $u->id }}" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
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
            <div class="border-t border-slate-200 px-5 py-3 dark:border-slate-800">{{ $users->links() }}</div>
        @endif
    </div>
</div>

<div id="add-user-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 right-0 left-0 z-50 hidden h-[calc(100%-1rem)] max-h-full w-full items-center justify-center overflow-x-hidden overflow-y-auto md:inset-0">
    <div class="relative max-h-full w-full max-w-md p-4">
        <div class="relative rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                <h2 class="text-base font-semibold">Tambah Pengguna Baru</h2>
                <button type="button" data-modal-hide="add-user-modal" aria-label="Tutup modal" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md text-slate-500 hover:bg-slate-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('users.store') }}" class="space-y-4 p-5">
                @csrf
                <div>
                    <label for="new_u_name" class="mb-1 block text-sm font-medium">Nama</label>
                    <input id="new_u_name" name="name" type="text" required class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label for="new_u_email" class="mb-1 block text-sm font-medium">Email</label>
                    <input id="new_u_email" name="email" type="email" required class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div>
                    <label for="new_u_role" class="mb-1 block text-sm font-medium">Role</label>
                    <select id="new_u_role" name="role" required class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        <option value="staff_gudang">Staff Gudang</option>
                        <option value="manajer_gudang">Manajer Gudang</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label for="new_u_pass" class="mb-1 block text-sm font-medium">Kata Sandi</label>
                    <input id="new_u_pass" name="password" type="password" required minlength="6" class="block min-h-[44px] w-full rounded-md border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" data-modal-hide="add-user-modal" class="min-h-[44px] rounded-md border border-slate-300 px-4 py-2 text-sm font-medium">Batal</button>
                    <button type="submit" class="min-h-[44px] rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
