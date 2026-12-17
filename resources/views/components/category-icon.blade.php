@props(['slug', 'class' => 'h-5 w-5'])

@switch($slug)
    @case('iphone')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
            <path d="M11 5.5h2M11.5 18.5h1" stroke-linecap="round" />
        </svg>
        @break
    @case('ipad')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="4" y="3" width="16" height="18" rx="2" />
            <path d="M11.5 18h1" stroke-linecap="round" />
        </svg>
        @break
    @case('mac')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3.5" y="4.5" width="17" height="11.5" rx="1.5" />
            <path d="M2 18.5h20" stroke-linecap="round" />
        </svg>
        @break
    @case('watch')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="6.5" y="6.5" width="11" height="11" rx="3" />
            <path d="M9 6.5V3.5h6v3M9 17.5v3h6v-3M12 10v2.5l1.5 1" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('airpods')
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M4.5 14v-2a7.5 7.5 0 0 1 15 0v2" stroke-linecap="round" />
            <rect x="3.5" y="13" width="3.5" height="6" rx="1.5" />
            <rect x="17" y="13" width="3.5" height="6" rx="1.5" />
        </svg>
        @break
    @default
        <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="5" y="5" width="14" height="14" rx="2.5" />
            <circle cx="12" cy="12" r="3" />
        </svg>
@endswitch
