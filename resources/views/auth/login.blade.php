@extends('layouts.guest')

@section('title', 'Masuk ke Stockify')

@section('content')
<div class="w-full max-w-md rounded-xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-50">Masuk ke Stockify</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
            Gunakan akun Admin, Manajer Gudang, atau Staff Gudang untuk mengelola stok.
        </p>
    </div>

    @include('components.alert')

    <div id="demo-fill-alert" role="status" class="mb-4 hidden items-center justify-between gap-2 rounded-md border border-teal-200 bg-teal-50 px-3.5 py-2.5 text-xs text-teal-900 dark:border-teal-900/60 dark:bg-teal-950/40 dark:text-teal-200">
        <span id="demo-fill-alert-text"></span>
        <button type="button" onclick="document.getElementById('demo-fill-alert').classList.add('hidden')" aria-label="Tutup notifikasi akun" class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded text-teal-800 hover:bg-teal-100 dark:text-teal-200 dark:hover:bg-teal-900/60">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
                Alamat Email
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@perusahaan.com"
                class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-amber-600 focus:ring-amber-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
                Kata Sandi
            </label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="block min-h-[44px] w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-amber-600 focus:ring-amber-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
            >
        </div>

        <div class="flex items-center gap-2">
            <input
                id="remember"
                name="remember"
                type="checkbox"
                class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-600 dark:border-slate-600 dark:bg-slate-800"
            >
            <label for="remember" class="text-sm text-slate-700 dark:text-slate-300">
                Ingat sesi saya
            </label>
        </div>

        <button
            type="submit"
            class="flex min-h-[44px] w-full items-center justify-center rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow-2xs hover:bg-amber-700 focus:ring-4 focus:ring-amber-500/30"
        >
            Masuk ke Dashboard
        </button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 dark:border-slate-800">
        <p class="mb-2.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
            Template Akun Cepat (Password: <code class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-900 dark:bg-slate-800 dark:text-slate-100">password</code>)
        </p>
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
            <button
                type="button"
                data-demo-email="admin@stockify.test"
                class="demo-account-btn flex min-h-[44px] flex-col items-start justify-center rounded-lg border border-slate-200/90 bg-slate-50/80 px-3 py-2 text-left hover:border-amber-600 hover:bg-amber-50/50 hover:shadow-2xs dark:border-slate-700 dark:bg-slate-800/70 dark:hover:border-amber-500 dark:hover:bg-slate-800"
            >
                <span class="text-xs font-semibold text-slate-900 dark:text-slate-100">Admin</span>
                <span class="truncate text-[11px] text-slate-600 dark:text-slate-400">admin@stockify.test</span>
            </button>
            <button
                type="button"
                data-demo-email="manajer@stockify.test"
                class="demo-account-btn flex min-h-[44px] flex-col items-start justify-center rounded-lg border border-slate-200/90 bg-slate-50/80 px-3 py-2 text-left hover:border-amber-600 hover:bg-amber-50/50 hover:shadow-2xs dark:border-slate-700 dark:bg-slate-800/70 dark:hover:border-amber-500 dark:hover:bg-slate-800"
            >
                <span class="text-xs font-semibold text-slate-900 dark:text-slate-100">Manajer</span>
                <span class="truncate text-[11px] text-slate-600 dark:text-slate-400">manajer@stockify.test</span>
            </button>
            <button
                type="button"
                data-demo-email="staff@stockify.test"
                class="demo-account-btn flex min-h-[44px] flex-col items-start justify-center rounded-lg border border-slate-200/90 bg-slate-50/80 px-3 py-2 text-left hover:border-amber-600 hover:bg-amber-50/50 hover:shadow-2xs dark:border-slate-700 dark:bg-slate-800/70 dark:hover:border-amber-500 dark:hover:bg-slate-800"
            >
                <span class="text-xs font-semibold text-slate-900 dark:text-slate-100">Staff</span>
                <span class="truncate text-[11px] text-slate-600 dark:text-slate-400">staff@stockify.test</span>
            </button>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.demo-account-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const alertBox = document.getElementById('demo-fill-alert');
            const alertText = document.getElementById('demo-fill-alert-text');
            if (emailInput && passwordInput) {
                emailInput.value = btn.dataset.demoEmail;
                passwordInput.value = 'password';
                if (alertBox && alertText) {
                    alertText.textContent = 'Template akun ' + btn.dataset.demoEmail + ' diisi. Klik Masuk ke Dashboard.';
                    alertBox.classList.remove('hidden');
                    alertBox.classList.add('flex');
                }
                emailInput.focus();
            }
        });
    });
</script>
@endsection
