@php
    $appName = \App\Models\Setting::getValue('app_name', 'Stockify');
    $warehouseName = \App\Models\Setting::getValue('warehouse_name', 'Gudang Pusat');
    $appLogo = \App\Models\Setting::getValue('logo');
    $user = auth()->user();
    $pendingTxCount = \App\Models\StockTransaction::query()->where('status', 'pending')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ $appName }}</title>
    <script>
        if (localStorage.getItem('stockify-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        if (localStorage.getItem('stockify-sidebar-collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-[#0B1120] dark:text-slate-50">
    {{-- Top Navbar --}}
    <header class="fixed top-0 z-40 w-full border-b border-slate-200/80 bg-white/95 backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/95">
        <div class="flex items-center justify-between px-4 py-2.5 lg:px-6">
            <div class="flex items-center gap-2.5">
                <button
                    data-drawer-target="stockify-sidebar"
                    data-drawer-toggle="stockify-sidebar"
                    aria-controls="stockify-sidebar"
                    aria-label="Buka menu navigasi"
                    type="button"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 lg:hidden dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <button
                    id="sidebar-collapse-toggle"
                    type="button"
                    aria-controls="stockify-sidebar"
                    aria-expanded="true"
                    aria-label="Ciutkan atau lebarkan sidebar"
                    title="Ciutkan / lebarkan sidebar"
                    class="hidden min-h-[40px] min-w-[40px] items-center justify-center rounded-lg border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 lg:inline-flex dark:border-slate-700/80 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100"
                >
                    <svg id="sidebar-collapse-icon" class="h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    @if($appLogo)
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="{{ $appName }}" width="36" height="36" class="h-9 w-9 rounded-md object-cover">
                    @else
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-slate-800 text-xs font-bold tracking-tight text-white dark:bg-teal-700" aria-hidden="true">ST</span>
                    @endif
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $appName }}</span>
                        <span class="hidden text-xs text-slate-600 sm:block dark:text-slate-400">{{ $warehouseName }}</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    data-open-command-palette
                    aria-label="Buka pencarian cepat"
                    class="hidden min-h-[40px] items-center gap-2.5 rounded-lg border border-slate-200/90 bg-slate-50/80 px-3 py-1.5 text-xs text-slate-500 hover:border-slate-300 hover:bg-slate-100 hover:text-slate-800 md:inline-flex dark:border-slate-700/80 dark:bg-slate-800/70 dark:text-slate-400 dark:hover:border-slate-600 dark:hover:text-slate-200"
                >
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                    <span>Cari menu atau aksi...</span>
                    <kbd class="rounded border border-slate-200 bg-white px-1.5 py-0.5 font-sans text-[10px] font-semibold text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">Ctrl K</kbd>
                </button>

                <button
                    id="theme-toggle"
                    type="button"
                    aria-label="Ubah tema terang atau gelap"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-slate-200/80 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <button
                    type="button"
                    data-dropdown-toggle="user-menu-dropdown"
                    aria-label="Menu akun pengguna"
                    class="flex min-h-[44px] items-center gap-2.5 rounded-lg border border-slate-200/80 bg-white px-2.5 py-1.5 text-left hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:hover:bg-slate-800"
                >
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-800 text-xs font-semibold text-white dark:bg-teal-700">
                        {{ $user->initials() }}
                    </span>
                    <span class="hidden sm:block">
                        <span class="block text-xs font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</span>
                        <span class="block text-[11px] text-slate-600 dark:text-slate-400">{{ $user->roleLabel() }}</span>
                    </span>
                </button>

                <div id="user-menu-dropdown" class="z-50 hidden w-56 rounded-lg border border-slate-200 bg-white shadow-md dark:border-slate-700 dark:bg-slate-900">
                    <div class="border-b border-slate-200 px-4 py-3 dark:border-slate-800">
                        <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-600 dark:text-slate-400">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="p-1.5">
                        @csrf
                        <button type="submit" class="flex min-h-[44px] w-full items-center rounded-md px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                            Keluar dari Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Sidebar --}}
    <aside
        id="stockify-sidebar"
        aria-label="Navigasi utama"
        class="fixed top-0 left-0 z-30 h-screen w-64 -translate-x-full border-r border-slate-200/80 bg-white pt-16 transition-[width,transform] duration-200 ease-out lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900"
    >
        <nav class="flex h-full flex-col justify-between overflow-y-auto px-3 py-4">
            <div class="space-y-5">
                <div>
                    <p class="sidebar-group-title px-3 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">Operasional</p>
                    <ul class="space-y-1">
                        <li>
                            <a
                                href="{{ route('dashboard') }}"
                                title="Dashboard"
                                @if(request()->routeIs('dashboard')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                                </svg>
                                <span class="sidebar-label">Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('products.index') }}"
                                title="Produk"
                                @if(request()->routeIs('products.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <span class="sidebar-label">Produk</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('stock.index') }}"
                                title="Transaksi Stok"
                                @if(request()->routeIs('stock.index')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('stock.index') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                                <span class="sidebar-label">Transaksi Stok</span>
                                @if($pendingTxCount > 0)
                                    <span class="sidebar-badge ml-auto inline-flex items-center rounded-full bg-amber-600 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-white">
                                        {{ $pendingTxCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        @if($user->hasRole('admin', 'manajer_gudang'))
                        <li>
                            <a
                                href="{{ route('stock.opname') }}"
                                title="Stock Opname"
                                @if(request()->routeIs('stock.opname*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('stock.opname*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                                <span class="sidebar-label">Stock Opname</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>

                @if($user->hasRole('admin', 'manajer_gudang'))
                <div>
                    <p class="sidebar-group-title px-3 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">Master & Laporan</p>
                    <ul class="space-y-1">
                        @if($user->isAdmin())
                        <li>
                            <a
                                href="{{ route('categories.index') }}"
                                title="Kategori"
                                @if(request()->routeIs('categories.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <span class="sidebar-label">Kategori</span>
                            </a>
                        </li>
                        @endif
                        <li>
                            <a
                                href="{{ route('suppliers.index') }}"
                                title="Supplier"
                                @if(request()->routeIs('suppliers.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('suppliers.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                </svg>
                                <span class="sidebar-label">Supplier</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('reports.index') }}"
                                title="Laporan"
                                @if(request()->routeIs('reports.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('reports.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="sidebar-label">Laporan</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                @if($user->isAdmin())
                <div>
                    <p class="sidebar-group-title px-3 pb-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400">Administrasi</p>
                    <ul class="space-y-1">
                        <li>
                            <a
                                href="{{ route('users.index') }}"
                                title="Pengguna"
                                @if(request()->routeIs('users.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('users.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span class="sidebar-label">Pengguna</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('settings.index') }}"
                                title="Pengaturan"
                                @if(request()->routeIs('settings.*')) aria-current="page" @endif
                                class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('settings.*') ? 'bg-slate-900 text-white shadow-xs dark:bg-teal-700' : 'text-slate-700 hover:bg-slate-100/90 hover:text-slate-900 dark:text-slate-200 dark:hover:bg-slate-800/80' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="sidebar-label">Pengaturan</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endif
            </div>

            <div class="sidebar-footer-text border-t border-slate-200/80 pt-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
                <p class="font-medium text-slate-700 dark:text-slate-300">Role aktif: {{ $user->roleLabel() }}</p>
            </div>
        </nav>
    </aside>

    {{-- Skeleton Page Loader --}}
    @include('components.skeleton-page')

    {{-- Main Content --}}
    <div id="stockify-main-shell" class="flex min-h-screen flex-col pt-16 transition-[padding] duration-200 ease-out lg:pl-64">
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div id="stockify-main-content" class="mx-auto w-full max-w-7xl transition-opacity duration-150">
                @include('components.alert')
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-slate-200/80 bg-white px-6 py-3 text-xs text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between">
                <span>{{ $appName }} - {{ $warehouseName }}</span>
                <span class="hidden text-slate-400 sm:inline">Tekan <kbd class="rounded border border-slate-200 px-1 py-0.5 text-[10px] dark:border-slate-700">Ctrl K</kbd> untuk navigasi cepat</span>
            </div>
        </footer>
    </div>

    {{-- Quick Command Palette Modal --}}
    <div id="stockify-command-modal" role="dialog" aria-modal="true" aria-label="Navigasi cepat Stockify" class="fixed inset-0 z-50 hidden items-start justify-center bg-slate-950/45 p-4 pt-20 backdrop-blur-xs">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-center gap-3 border-b border-slate-200/80 px-4 py-3 dark:border-slate-800">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
                <input
                    id="stockify-command-input"
                    type="text"
                    placeholder="Ketik nama halaman atau aksi..."
                    class="w-full border-0 bg-transparent p-0 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-0 dark:text-slate-100"
                    style="box-shadow: none;"
                >
                <button type="button" data-close-command-palette class="rounded-md border border-slate-200 px-2 py-1 text-[11px] font-medium text-slate-500 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800">Esc</button>
            </div>
            <div class="max-h-72 overflow-y-auto p-2">
                <a href="{{ route('dashboard') }}" data-cmd-search="dashboard beranda ringkasan" class="stockify-cmd-item flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                    <span>Buka Dashboard</span>
                    <span class="text-xs text-slate-400">Halaman</span>
                </a>
                <a href="{{ route('products.index') }}" data-cmd-search="produk barang sku daftar" class="stockify-cmd-item flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                    <span>Daftar Produk &amp; SKU</span>
                    <span class="text-xs text-slate-400">Halaman</span>
                </a>
                <a href="{{ route('stock.index') }}" data-cmd-search="transaksi stok masuk keluar" class="stockify-cmd-item flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                    <span>Catat Transaksi Stok</span>
                    <span class="text-xs text-slate-400">Operasional</span>
                </a>
                @if($user->hasRole('admin', 'manajer_gudang'))
                <a href="{{ route('stock.opname') }}" data-cmd-search="stock opname audit fisik" class="stockify-cmd-item flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                    <span>Stock Opname Gudang</span>
                    <span class="text-xs text-slate-400">Operasional</span>
                </a>
                <a href="{{ route('reports.index') }}" data-cmd-search="laporan export rekap" class="stockify-cmd-item flex items-center justify-between rounded-lg px-3 py-2.5 text-sm text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                    <span>Laporan Gudang</span>
                    <span class="text-xs text-slate-400">Laporan</span>
                </a>
                @endif
                <button type="button" id="preview-skeleton-btn" data-cmd-search="skeleton loading animasi preview" class="stockify-cmd-item flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm text-amber-700 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-950/30">
                    <span>Pratinjau Animasi Skeleton Page</span>
                    <span class="text-xs text-amber-600/80 dark:text-amber-400/80">Aksi</span>
                </button>
            </div>
        </div>
    </div>
</body>
</html>
