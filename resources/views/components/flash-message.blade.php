@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.150ms
        class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
        <div class="flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="9" />
                <path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" @click="show = false" class="rounded p-1 text-emerald-700 transition-colors hover:bg-emerald-100" aria-label="Tutup">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M18 6 6 18M6 6l12 12" stroke-linecap="round" />
            </svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.150ms
        class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
        <div class="flex items-center gap-2.5">
            <svg class="h-4 w-4 shrink-0 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 8v5M12 16h.01" stroke-linecap="round" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" @click="show = false" class="rounded p-1 text-red-700 transition-colors hover:bg-red-100" aria-label="Tutup">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M18 6 6 18M6 6l12 12" stroke-linecap="round" />
            </svg>
        </button>
    </div>
@endif
