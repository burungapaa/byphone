<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Akun' }} — BY Phone</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col justify-center bg-neutral-50 px-4 py-12 text-neutral-900 antialiased">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-neutral-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-neutral-900 text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                        <path d="M11 5.5h2" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="text-lg font-semibold tracking-tight">BY Phone</span>
            </a>
        </div>

        <div class="rounded-2xl border border-neutral-200/80 bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.04)] sm:p-8">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-neutral-500">
            <a href="{{ route('home') }}" class="transition-colors hover:text-neutral-900">Kembali ke Beranda Toko</a>
        </p>
    </div>
</body>
</html>
