<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — BY Phone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-neutral-50 px-4 text-neutral-900 antialiased">
    <div class="w-full max-w-md rounded-2xl border border-neutral-200/80 bg-white p-8 text-center shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
        <p class="font-mono text-xs font-medium text-red-600">403</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-neutral-900">Akses tidak diizinkan</h1>
        <p class="mt-2 text-sm leading-relaxed text-neutral-600">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>
        <div class="mt-6 flex items-center justify-center gap-3">
            <a href="{{ url('/') }}" class="btn-primary">Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
