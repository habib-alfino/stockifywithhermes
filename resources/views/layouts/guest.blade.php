<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') - {{ \App\Models\Setting::getValue('app_name', 'Stockify') }}</title>
    <script>
        if (localStorage.getItem('stockify-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden bg-slate-50 text-slate-900 antialiased dark:bg-[#0B1120] dark:text-slate-50">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-32 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-teal-500/10 blur-3xl dark:bg-teal-500/10"></div>
        <div class="absolute right-0 bottom-0 h-72 w-72 rounded-full bg-amber-500/10 blur-3xl dark:bg-amber-500/10"></div>
    </div>
    <div class="flex min-h-screen flex-col justify-between">
        <header class="flex items-center justify-between px-6 py-4">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-slate-800 text-xs font-bold tracking-tight text-white dark:bg-teal-700" aria-hidden="true">ST</span>
                <span class="text-base font-semibold tracking-tight text-slate-900 dark:text-slate-50">{{ \App\Models\Setting::getValue('app_name', 'Stockify') }}</span>
            </div>
            <button
                id="theme-toggle"
                type="button"
                aria-label="Ubah mode tampilan"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-slate-200/80 bg-white text-slate-700 shadow-2xs hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
                <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </header>

        <main class="flex flex-1 items-center justify-center px-4 py-8">
            @yield('content')
        </main>

        <footer class="px-6 py-4 text-center text-xs text-slate-600 dark:text-slate-400">
            {{ \App\Models\Setting::getValue('warehouse_name', 'Gudang Stockify') }}
        </footer>
    </div>
</body>
</html>
