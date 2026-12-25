# DESIGN.md: Stockify

## Identity & Character
- **Product**: Stockify (Aplikasi Manajemen Stok Barang & Operasional Gudang)
- **Audience**: Admin, Manajer Gudang, dan Staff Gudang
- **Personality**: Presisi operasional, ringkas, cepat dipindai (*warehouse-grade clarity*), tanpa dekorasi berlebihan.
- **Identity Motif**: Penanda status stok berbasis angka tabular (`tabular-nums`) dan aksen garis/indikator semantik yang konsisten untuk membedakan stok masuk, stok keluar, dan stok menipis.

## Dials
`Dial: ENERGY 1 / RHYTHM 2 / MOTION 1`
- **ENERGY 1**: Tenang dan fokus pada keterbacaan data operasional harian.
- **RHYTHM 2**: Kerangka aplikasi konsisten (sidebar + topbar), namun komposisi tiap bagian bervariasi sesuai fungsi (ringkasan KPI, tabel transaksi padat, dan panel aksi cepat).
- **MOTION 1**: Transisi ringan hanya pada hover, focus, drawer, dan modal (patuh pada `prefers-reduced-motion: reduce`).

## Color System (Light Primary + Dark Mode Toggle)
- **Neutral Base (Light)**: Background `#F8FAFC`, Surface/Card `#FFFFFF`, Border `#E2E8F0`, Primary Text `#0F172A`, Secondary Text `#475569`.
- **Neutral Base (Dark)**: Background `#0B1120`, Surface/Card `#111827`, Border `#1E293B`, Primary Text `#F8FAFC`, Secondary Text `#94A3B8`.
- **Core Color 1 (Structural Navy)**: `#1E293B` untuk sidebar aktif, header tabel, dan jangkar navigasi.
- **Core Color 2 (Warehouse Teal)**: `#0F766E` untuk indikator barang masuk dan status stok aman.
- **Deliberate Accent (Safety Amber)**: `#D97706` (hover `#B45309`) untuk tombol aksi utama (CTA) dan penanda stok menipis/perlu perhatian.
- **Semantic Danger**: `#DC2626` hanya untuk error validasi, stok habis/kritis, dan aksi hapus.
- **Contrast**: Seluruh teks dan kontrol wajib memenuhi WCAG AA (minimal 4.5:1 teks normal, 3:1 teks besar) di mode terang maupun gelap.

## Typography
- **UI Font**: `Instrument Sans`, ui-sans-serif, system-ui, sans-serif (sudah terkonfigurasi di `resources/css/app.css`).
- **Numeric Alignment**: Gunakan `tabular-nums` pada seluruh kolom jumlah stok, harga beli/jual, dan kode transaksi agar mudah dipindai vertikal.
- **Hierarchy**: Satu `<h1>` per halaman untuk judul modul aktif, tanpa eyebrow pill dekoratif atau huruf kapital berjarak lebar yang tidak fungsional.

## Layout, Spacing & Components (Tailwind CSS + Flowbite)
- **App Shell**:
  - Sidebar kiri responsif (collapsible di mobile, target sentuh minimal 44px) yang hanya menampilkan menu sesuai role pengguna (Admin, Manajer Gudang, Staff Gudang).
  - Topbar ringkas berisi nama halaman/konteks, toggle light/dark mode, dan menu akun.
- **Radius**:
  - Panel & kartu: `rounded-lg`
  - Input, select, & tombol: `rounded-md`
  - Pill (`rounded-full`): hanya untuk avatar inisial dan badge status singkat yang fungsional.
- **Elevation**: Kartu dan tabel menggunakan border `1px` tanpa bayangan besar; `shadow-md` hanya dipakai pada dropdown, modal, dan drawer yang melayang di atas konten.
- **UI States**: Setiap daftar data dan ringkasan wajib menyediakan **Empty state**, **Loading state**, dan **Error state**.
- **Visual Assets**: Gunakan placeholder jujur (`[LOGO]` / tipografi `Stockify`, avatar berbasis inisial pengguna) sebelum aset logo/foto final dikonfirmasi.
