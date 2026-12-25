<div
    id="stockify-page-skeleton"
    aria-hidden="true"
    class="pointer-events-none fixed inset-0 z-20 hidden pt-16 lg:pl-64"
>
    <div id="stockify-skeleton-inner" class="mx-auto w-full max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
        {{-- Header skeleton --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <div class="skeleton-shimmer h-7 w-56 rounded-lg"></div>
                <div class="skeleton-shimmer h-4 w-72 rounded-md"></div>
            </div>
            <div class="flex gap-2">
                <div class="skeleton-shimmer h-11 w-36 rounded-lg"></div>
                <div class="skeleton-shimmer h-11 w-32 rounded-lg"></div>
            </div>
        </div>

        {{-- KPI Cards skeleton --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @for ($i = 0; $i < 4; $i++)
                <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between">
                        <div class="skeleton-shimmer h-3.5 w-28 rounded"></div>
                        <div class="skeleton-shimmer h-8 w-8 rounded-lg"></div>
                    </div>
                    <div class="skeleton-shimmer mt-4 h-8 w-20 rounded-md"></div>
                    <div class="skeleton-shimmer mt-3 h-2 w-full rounded-full"></div>
                </div>
            @endfor
        </div>

        {{-- Split panels skeleton --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200/80 bg-white p-5 lg:col-span-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="skeleton-shimmer h-5 w-40 rounded"></div>
                <div class="mt-5 space-y-3.5">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="space-y-1.5">
                            <div class="flex justify-between">
                                <div class="skeleton-shimmer h-3 w-32 rounded"></div>
                                <div class="skeleton-shimmer h-3 w-14 rounded"></div>
                            </div>
                            <div class="skeleton-shimmer h-2 w-full rounded-full"></div>
                        </div>
                    @endfor
                </div>
            </div>
            <div class="rounded-xl border border-slate-200/80 bg-white p-5 lg:col-span-7 dark:border-slate-800 dark:bg-slate-900">
                <div class="skeleton-shimmer mb-4 h-5 w-44 rounded"></div>
                <div class="space-y-3">
                    @for ($i = 0; $i < 5; $i++)
                        <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3 last:border-b-0 dark:border-slate-800/80">
                            <div class="skeleton-shimmer h-4 w-44 rounded"></div>
                            <div class="skeleton-shimmer h-4 w-20 rounded"></div>
                            <div class="skeleton-shimmer h-6 w-16 rounded-full"></div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
