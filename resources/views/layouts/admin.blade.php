<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') - Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-50 text-neutral-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        
        <div x-show="sidebarOpen" x-transition.opacity style="display: none;" @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-neutral-900/30 lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-neutral-200 bg-white transition-transform duration-200 ease-smooth lg:static lg:translate-x-0">
            <div class="flex h-16 items-center justify-between border-b border-neutral-200/80 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-900 text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                            <path d="M11 5.5h2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-sm font-semibold leading-none text-neutral-900">BY Phone</span>
                        <span class="mt-0.5 block text-xs text-neutral-500">Administrator</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1 text-neutral-500 hover:bg-neutral-100 lg:hidden" aria-label="Tutup Menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M18 6 6 18M6 6l12 12" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 p-4" aria-label="Navigasi Admin">
                <p class="px-2.5 pb-1.5 text-xs font-medium text-neutral-500">Ringkasan</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-brand' : 'text-neutral-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="7" height="9" rx="1.5" />
                        <rect x="14" y="3" width="7" height="5" rx="1.5" />
                        <rect x="14" y="12" width="7" height="9" rx="1.5" />
                        <rect x="3" y="16" width="7" height="5" rx="1.5" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <p class="px-2.5 pb-1.5 pt-5 text-xs font-medium text-neutral-500">Operasional Toko</p>
                <a href="{{ route('admin.products.index') }}"
                    class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.products.*') ? 'text-brand' : 'text-neutral-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5" />
                        <path d="M11 5.5h2" stroke-linecap="round" />
                    </svg>
                    <span>Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-brand' : 'text-neutral-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M4 6h16M4 12h16M4 18h10" stroke-linecap="round" />
                    </svg>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.orders.*') ? 'text-brand' : 'text-neutral-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 7h12l-1 12H7L6 7Z" stroke-linejoin="round" />
                        <path d="M9 7a3 3 0 0 1 6 0" stroke-linecap="round" />
                    </svg>
                    <span>Pesanan</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-neutral-100 text-neutral-900' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900' }}">
                    <svg class="h-4 w-4 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-brand' : 'text-neutral-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" stroke-linecap="round" />
                    </svg>
                    <span>Pengguna</span>
                </a>
            </nav>

            <div class="border-t border-neutral-200/80 p-4 space-y-1">
                <a href="{{ route('home') }}" class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-sm text-neutral-600 transition-colors hover:bg-neutral-100 hover:text-neutral-900">
                    <svg class="h-4 w-4 shrink-0 text-neutral-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Lihat Toko</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-9 w-full items-center gap-2.5 rounded-lg px-2.5 text-sm text-red-600 transition-colors hover:bg-red-50">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-neutral-200/80 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="rounded-lg border border-neutral-200 p-2 text-neutral-600 hover:bg-neutral-100 lg:hidden" aria-label="Buka Navigasi">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-neutral-900">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-neutral-600 sm:inline">{{ Auth::user()->name }}</span>
                    <span class="rounded-md border border-neutral-200 bg-neutral-50 px-2.5 py-1 text-xs font-medium text-neutral-700">
                        Admin
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl">
                    <x-flash-message />
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
