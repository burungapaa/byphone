<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BY Phone') — BY Phone</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-neutral-50 text-neutral-900 antialiased" x-data="{ mobileNav: false }">
    
    <header class="sticky top-0 z-40 border-b border-neutral-200/80 bg-white/95 backdrop-blur-sm">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-neutral-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-900 text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                            <path d="M11 5.5h2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="text-base font-semibold tracking-tight">BY Phone</span>
                </a>

                <nav class="hidden items-center gap-1 lg:flex" aria-label="Kategori Produk">
                    @foreach ($navCategories ?? [] as $cat)
                        <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ request('category') === $cat->slug ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-100 hover:text-neutral-900' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="flex flex-1 items-center justify-end gap-3">
                <form action="{{ route('catalog.index') }}" method="GET" class="hidden w-full max-w-xs md:block">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" stroke-linecap="round" />
                        </svg>
                        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk"
                            class="h-9 w-full rounded-lg border border-neutral-200 bg-neutral-50 pl-9 pr-3 text-sm text-neutral-900 placeholder:text-neutral-400 transition-colors focus:border-brand focus:bg-white focus:outline-none focus:ring-1 focus:ring-brand">
                    </div>
                </form>

                <a href="{{ route('cart.index') }}"
                    class="relative inline-flex h-9 items-center gap-2 rounded-lg border border-neutral-200 bg-white px-3 text-sm font-medium text-neutral-700 transition-colors hover:bg-neutral-100 hover:text-neutral-900"
                    aria-label="Keranjang Belanja">
                    <svg class="h-4 w-4 text-neutral-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 7h12l-1 12H7L6 7Z" stroke-linejoin="round" />
                        <path d="M9 7a3 3 0 0 1 6 0" stroke-linecap="round" />
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    @if (($navCartCount ?? 0) > 0)
                        <span class="inline-flex min-w-[20px] items-center justify-center rounded-md bg-brand px-1.5 py-0.5 font-mono text-xs font-medium text-white tabular-nums">
                            {{ $navCartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.outside="open = false"
                            class="inline-flex h-9 items-center gap-2 rounded-lg border border-neutral-200 bg-white px-3 text-sm font-medium text-neutral-800 transition-colors hover:bg-neutral-100">
                            <span class="hidden max-w-[120px] truncate sm:inline">{{ Auth::user()->name }}</span>
                            <span class="sm:hidden">Akun</span>
                            <svg class="h-4 w-4 text-neutral-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <div x-show="open" x-transition.opacity.duration.150ms style="display: none;"
                            class="absolute right-0 mt-2 w-56 rounded-xl border border-neutral-200 bg-white p-1.5 shadow-[0_8px_24px_rgba(0,0,0,0.06)]">
                            <div class="border-b border-neutral-100 px-3 py-2">
                                <p class="truncate text-sm font-medium text-neutral-900">{{ Auth::user()->name }}</p>
                                <p class="truncate text-xs text-neutral-500">{{ Auth::user()->email }}</p>
                            </div>

                            @if (Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-brand transition-colors hover:bg-brand-soft">
                                    Panel Admin
                                </a>
                            @endif

                            <a href="{{ route('orders.index') }}" class="mt-0.5 block rounded-lg px-3 py-2 text-sm text-neutral-700 transition-colors hover:bg-neutral-100 hover:text-neutral-900">
                                Riwayat Pesanan
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-neutral-700 transition-colors hover:bg-neutral-100 hover:text-neutral-900">
                                Profil Akun
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-neutral-100 pt-1">
                                @csrf
                                <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-600 transition-colors hover:bg-red-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden items-center gap-3 sm:flex">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-neutral-700 transition-colors hover:text-neutral-900">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex h-9 items-center rounded-lg bg-neutral-900 px-4 text-sm font-medium text-white transition-colors hover:bg-neutral-800">
                            Daftar
                        </a>
                    </div>
                @endauth

                <button type="button" @click="mobileNav = !mobileNav"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-neutral-200 bg-white text-neutral-700 lg:hidden"
                    aria-label="Menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileNav" x-transition.opacity.duration.150ms style="display: none;"
            class="border-t border-neutral-200 bg-white px-4 py-4 lg:hidden">
            <form action="{{ route('catalog.index') }}" method="GET" class="mb-3">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk"
                    class="input-field h-10">
            </form>
            <div class="grid grid-cols-2 gap-1.5">
                <a href="{{ route('catalog.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-neutral-800 hover:bg-neutral-100">
                    Semua Produk
                </a>
                @foreach ($navCategories ?? [] as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="rounded-lg px-3 py-2 text-sm text-neutral-700 hover:bg-neutral-100">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
            @guest
                <div class="mt-4 flex items-center gap-2 border-t border-neutral-100 pt-3 sm:hidden">
                    <a href="{{ route('login') }}" class="btn-secondary flex-1 py-2 text-center">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary flex-1 py-2 text-center">Daftar</a>
                </div>
            @endguest
        </div>
    </header>

    <main class="flex-1">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <x-flash-message />
            @yield('content')
        </div>
    </main>

    <footer class="border-t border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-neutral-900 text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                            </svg>
                        </span>
                        <span class="text-base font-semibold text-neutral-900">BY Phone</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                        Toko ritel perangkat gadget resmi di Indonesia dengan garansi resmi, harga transparan, dan pengiriman berasuransi.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-neutral-900">Kategori Produk</h3>
                    <ul class="mt-3 space-y-2 text-sm text-neutral-600">
                        @foreach ($navCategories ?? [] as $cat)
                            <li>
                                <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="transition-colors hover:text-neutral-900">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-neutral-900">Layanan Pelanggan</h3>
                    <ul class="mt-3 space-y-2 text-sm text-neutral-600">
                        <li><a href="{{ route('catalog.index') }}" class="transition-colors hover:text-neutral-900">Katalog Resmi</a></li>
                        <li><a href="{{ route('cart.index') }}" class="transition-colors hover:text-neutral-900">Keranjang Belanja</a></li>
                        <li><a href="{{ route('orders.index') }}" class="transition-colors hover:text-neutral-900">Lacak Pesanan</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="transition-colors hover:text-neutral-900">Pengaturan Akun</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-neutral-900">Gerai & Kontak</h3>
                    <ul class="mt-3 space-y-2 text-sm text-neutral-600">
                        <li>Jl. Moses Gatotkaca No.60, Mrican, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281</li>
                        <li>Buka Setiap Hari: 10.00 - 21.00 WIB</li>
                        <li class="font-mono text-xs text-neutral-700"></li>
                        <li>Instagram / TikTok: @byphone.id</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-start justify-between gap-2 border-t border-neutral-100 pt-6 text-xs text-neutral-500 sm:flex-row sm:items-center">
                <p>BY Phone Indonesia. Dijamin ORI!!!.</p>
                <p class="font-mono">TAM/BliBli</p>
            </div>
        </div>
    </footer>
</body>
</html>
