<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName }} - Sistem Manajemen Stok Barang</title>
    <script>
        if (localStorage.getItem('stockify-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-[#0B1120] dark:text-slate-50">
    <div class="flex min-h-screen flex-col">
        {{-- Header & Nav --}}
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-slate-800 text-xs font-bold tracking-tight text-white dark:bg-teal-700" aria-hidden="true">ST</span>
                    <div class="leading-tight">
                        <span class="block text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $appName }}</span>
                        <span class="hidden text-xs text-slate-600 sm:block dark:text-slate-400">{{ $warehouseName }}</span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-4">
                    <a href="#alur-kerja" class="hidden min-h-[44px] items-center px-2 text-sm font-medium text-slate-700 hover:text-slate-900 md:inline-flex dark:text-slate-300 dark:hover:text-white">
                        Alur Kerja
                    </a>
                    <a href="#peran" class="hidden min-h-[44px] items-center px-2 text-sm font-medium text-slate-700 hover:text-slate-900 md:inline-flex dark:text-slate-300 dark:hover:text-white">
                        Hak Akses
                    </a>
                    <a href="#modul" class="hidden min-h-[44px] items-center px-2 text-sm font-medium text-slate-700 hover:text-slate-900 md:inline-flex dark:text-slate-300 dark:hover:text-white">
                        Preview Modul
                    </a>

                    <button
                        id="theme-toggle"
                        type="button"
                        aria-label="Ubah tema terang atau gelap"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
                    >
                        <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                        <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                        </svg>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                            Masuk ke Sistem
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 space-y-10 px-4 py-8 sm:px-6 sm:py-10">
            {{-- Operational Info Alert --}}
            <div id="welcome-info-alert" role="status" class="flex items-start justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
                <div>
                    <span class="font-semibold">Akses Internal Gudang:</span>
                    Silakan masuk menggunakan akun Admin, Manajer Gudang, atau Staff Gudang. Template akun cepat tersedia di halaman login.
                </div>
                <button type="button" data-dismiss-target="#welcome-info-alert" aria-label="Tutup informasi akses" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-amber-900 hover:bg-amber-100 dark:text-amber-200 dark:hover:bg-amber-900/50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Hero Split + Live Stock Preview --}}
            <section id="ringkasan" class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                <div class="space-y-5 lg:col-span-6">
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl dark:text-slate-50">
                        Kontrol stok gudang dari penerimaan hingga stock opname.
                    </h1>
                    <p class="text-base leading-relaxed text-slate-600 dark:text-slate-400">
                        {{ $appInfo }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                                Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center rounded-md bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                                Masuk ke Sistem Stockify
                            </a>
                        @endauth
                        <a href="#modul" class="inline-flex min-h-[44px] items-center rounded-md border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">
                            Lihat Preview Modul
                        </a>
                    </div>

                    {{-- Real Database Counts --}}
                    <dl class="grid grid-cols-2 gap-4 border-t border-slate-200 pt-5 sm:grid-cols-4 dark:border-slate-800">
                        <div>
                            <dt class="text-xs text-slate-600 dark:text-slate-400">Produk</dt>
                            <dd class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ number_format($productCount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-600 dark:text-slate-400">Kategori</dt>
                            <dd class="mt-1 text-2xl font-semibold tabular-nums text-teal-700 dark:text-teal-400">{{ number_format($categoryCount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-600 dark:text-slate-400">Supplier</dt>
                            <dd class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ number_format($supplierCount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-600 dark:text-slate-400">Transaksi</dt>
                            <dd class="mt-1 text-2xl font-semibold tabular-nums text-slate-900 dark:text-slate-50">{{ number_format($transactionCount) }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Live Database Product Snapshot --}}
                <div class="rounded-lg border border-slate-200 bg-white lg:col-span-6 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Snapshot Stok Gudang Aktif</h2>
                            <p class="text-xs text-slate-600 dark:text-slate-400">Cuplikan langsung dari tabel produk `stockify1`.</p>
                        </div>
                        <span class="rounded-full bg-teal-100 px-2.5 py-0.5 text-xs font-medium text-teal-800 dark:bg-teal-950 dark:text-teal-300">Live DB</span>
                    </div>

                    @if($previewProducts->isEmpty())
                        <div class="p-6 text-sm text-slate-600 dark:text-slate-400">
                            Belum ada data produk di database. Masuk sebagai Admin atau Manajer Gudang untuk menambahkan produk.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                    <tr>
                                        <th class="px-4 py-2.5">SKU</th>
                                        <th class="px-4 py-2.5">Produk</th>
                                        <th class="px-4 py-2.5">Kategori</th>
                                        <th class="px-4 py-2.5 text-right">Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    @foreach($previewProducts as $item)
                                        <tr>
                                            <td class="px-4 py-2.5 text-xs tabular-nums text-slate-600 dark:text-slate-400">{{ $item->sku }}</td>
                                            <td class="px-4 py-2.5 font-medium text-slate-900 dark:text-slate-100">{{ $item->name }}</td>
                                            <td class="px-4 py-2.5 text-slate-600 dark:text-slate-400">{{ $item->category?->name ?? '-' }}</td>
                                            <td class="px-4 py-2.5 text-right font-semibold tabular-nums {{ $item->current_stock <= $item->minimum_stock ? 'text-amber-700 dark:text-amber-400' : 'text-teal-700 dark:text-teal-400' }}">
                                                {{ $item->current_stock }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Operational Flow (4 stages, horizontal table/pipeline) --}}
            <section id="alur-kerja" class="space-y-4">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-50">Alur Operasional Gudang</h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Urutan kerja harian dari pendataan master barang sampai audit stok fisik.</p>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs font-semibold tabular-nums text-teal-700 dark:text-teal-400">01. Master Data</p>
                        <h3 class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-slate-100">Produk, Kategori & Supplier</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">Admin dan Manajer melengkapi SKU, harga beli/jual, stok minimum, atribut, dan pemasok.</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs font-semibold tabular-nums text-teal-700 dark:text-teal-400">02. Barang Masuk</p>
                        <h3 class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-slate-100">Penerimaan & Verifikasi</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">Transaksi masuk dicatat dan dikonfirmasi Staff Gudang sehingga stok bertambah akurat.</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs font-semibold tabular-nums text-amber-700 dark:text-amber-400">03. Barang Keluar</p>
                        <h3 class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-slate-100">Validasi & Pengiriman</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">Sistem mencegah pengeluaran melebihi stok tersedia dan menandai stok yang menipis.</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300">04. Opname & Laporan</p>
                        <h3 class="mt-1.5 text-sm font-semibold text-slate-900 dark:text-slate-100">Audit Fisik & Rekap</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">Selisih stok fisik disesuaikan lewat Stock Opname dan direkap pada laporan per periode.</p>
                    </div>
                </div>
            </section>

            {{-- Role Matrix --}}
            <section id="peran" class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Pembagian Hak Akses Gudang</h2>
                </div>
                <div class="grid grid-cols-1 divide-y divide-slate-200 md:grid-cols-3 md:divide-x md:divide-y-0 dark:divide-slate-800">
                    <div class="p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Admin</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">
                            Mengelola seluruh master data (produk, kategori, atribut, supplier), akun pengguna, laporan aktivitas, dan pengaturan aplikasi.
                        </p>
                    </div>
                    <div class="p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Manajer Gudang</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">
                            Memantau peringatan stok menipis, mengelola produk, mencatat transaksi masuk/keluar, stock opname, dan laporan stok.
                        </p>
                    </div>
                    <div class="p-5">
                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Staff Gudang</h3>
                        <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">
                            Melihat antrean tugas harian, mengonfirmasi penerimaan barang masuk, serta menyiapkan pengeluaran barang keluar.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Interactive Module Preview (Flowbite Tabs) --}}
            <section id="modul" class="rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-5 pt-4 dark:border-slate-800">
                    <h2 class="text-base font-semibold text-slate-900 dark:text-slate-50">Preview Modul Stockify</h2>
                    <ul class="mt-3 flex flex-wrap gap-2 text-sm font-medium" id="module-tabs" data-tabs-toggle="#module-tab-content" role="tablist">
                        <li role="presentation">
                            <button class="min-h-[44px] border-b-2 px-4 py-2" id="tab-produk-btn" data-tabs-target="#tab-produk" type="button" role="tab" aria-controls="tab-produk" aria-selected="true">
                                Produk & Atribut
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="min-h-[44px] border-b-2 px-4 py-2" id="tab-stok-btn" data-tabs-target="#tab-stok" type="button" role="tab" aria-controls="tab-stok" aria-selected="false">
                                Transaksi & Opname
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="min-h-[44px] border-b-2 px-4 py-2" id="tab-laporan-btn" data-tabs-target="#tab-laporan" type="button" role="tab" aria-controls="tab-laporan" aria-selected="false">
                                Laporan & Pengguna
                            </button>
                        </li>
                    </ul>
                </div>

                <div id="module-tab-content" class="p-5 text-sm text-slate-600 dark:text-slate-400">
                    <div id="tab-produk" role="tabpanel" aria-labelledby="tab-produk-btn" class="space-y-2">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">Manajemen Produk, Kategori, Supplier, dan Export CSV</p>
                        <p>Mendukung pencarian nama/SKU, filter kategori, pencatatan atribut khusus (warna, ukuran, berat), serta batas stok minimum per item.</p>
                    </div>
                    <div id="tab-stok" role="tabpanel" aria-labelledby="tab-stok-btn" class="hidden space-y-2">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">Pencatatan Masuk/Keluar, Konfirmasi Staff, dan Stock Opname</p>
                        <p>Transaksi dapat berstatus pending untuk dikonfirmasi Staff Gudang atau langsung completed, dilengkapi penyesuaian stok fisik melalui halaman Stock Opname.</p>
                    </div>
                    <div id="tab-laporan" role="tabpanel" aria-labelledby="tab-laporan-btn" class="hidden space-y-2">
                        <p class="font-semibold text-slate-900 dark:text-slate-100">Laporan Stok, Pergerakan Periode, Aktivitas Petugas, & Pengaturan</p>
                        <p>Menyajikan rekap stok berdasarkan kategori, ringkasan transaksi masuk/keluar per rentang tanggal, aktivitas transaksi tiap pengguna, serta pengaturan identitas gudang.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-slate-200 bg-white px-6 py-4 text-xs text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 sm:flex-row">
                <span>{{ $appName }} - {{ $warehouseName }}</span>
                <span>{{ $warehouseAddress ?: 'Sistem Manajemen Stok Barang' }}</span>
            </div>
        </footer>
    </div>
</body>
</html>
