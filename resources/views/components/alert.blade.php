@if (session('success'))
    <div id="alert-success" role="status" class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-teal-200/80 bg-teal-50/90 px-4 py-3 text-sm text-teal-900 shadow-2xs dark:border-teal-900/60 dark:bg-teal-950/40 dark:text-teal-200">
        <span>{{ session('success') }}</span>
        <button type="button" data-dismiss-target="#alert-success" aria-label="Tutup notifikasi" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-teal-800 hover:bg-teal-100 dark:text-teal-200 dark:hover:bg-teal-900/60">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div id="alert-error" role="alert" class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-red-200/80 bg-red-50/90 px-4 py-3 text-sm text-red-800 shadow-2xs dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300">
        <span>{{ session('error') }}</span>
        <button type="button" data-dismiss-target="#alert-error" aria-label="Tutup peringatan" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-red-800 hover:bg-red-100 dark:text-red-200 dark:hover:bg-red-900/60">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif

@if ($errors->any())
    <div id="alert-validation" role="alert" class="mb-4 flex items-start justify-between gap-3 rounded-xl border border-red-200/80 bg-red-50/90 px-4 py-3 text-sm text-red-800 shadow-2xs dark:border-red-900/60 dark:bg-red-950/40 dark:text-red-300">
        <div>
            <p class="font-medium">Periksa kembali input berikut:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" data-dismiss-target="#alert-validation" aria-label="Tutup peringatan validasi" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-red-800 hover:bg-red-100 dark:text-red-200 dark:hover:bg-red-900/60">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif
