@extends('layouts.storefront')

@section('title', 'Katalog Produk')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Katalog Produk</h1>
            <p class="mt-1 text-sm text-neutral-600">
                Menampilkan <span class="font-mono tabular-nums text-neutral-900">{{ $products->total() }}</span> perangkat resmi BY Phone.
            </p>
        </div>
    </div>

    <form action="{{ route('catalog.index') }}" method="GET" class="surface-card mt-6 p-4 sm:p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <label for="search" class="mb-1.5 block text-xs font-medium text-neutral-600">Cari Nama Produk</label>
                <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                    placeholder="Contoh: iPhone 16 Pro, MacBook" class="input-field h-10">
            </div>

            <div>
                <label for="category" class="mb-1.5 block text-xs font-medium text-neutral-600">Kategori</label>
                <select id="category" name="category" class="input-field h-10">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>
                            {{ $category->name }} ({{ $category->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="min_price" class="mb-1.5 block text-xs font-medium text-neutral-600">Harga Minimum (Rp)</label>
                <input id="min_price" type="number" name="min_price" min="0" step="100000"
                    value="{{ $filters['min_price'] ?? '' }}" placeholder="0" class="input-field h-10 tabular-nums">
            </div>

            <div>
                <label for="max_price" class="mb-1.5 block text-xs font-medium text-neutral-600">Harga Maksimum (Rp)</label>
                <input id="max_price" type="number" name="max_price" min="0" step="100000"
                    value="{{ $filters['max_price'] ?? '' }}" placeholder="30000000" class="input-field h-10 tabular-nums">
            </div>

            <div>
                <label for="sort" class="mb-1.5 block text-xs font-medium text-neutral-600">Urutkan</label>
                <select id="sort" name="sort" class="input-field h-10">
                    @foreach ($sortOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['sort'] ?? 'latest') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-neutral-100 pt-4">
            <div class="flex items-center gap-3">
                <label for="stock" class="text-xs font-medium text-neutral-600">Ketersediaan:</label>
                <select id="stock" name="stock" class="h-9 rounded-lg border border-neutral-200 bg-white px-3 text-sm text-neutral-800 focus:border-brand focus:outline-none">
                    @foreach ($stockOptions as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['stock'] ?? '') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                @if (collect($filters)->filter()->isNotEmpty())
                    <a href="{{ route('catalog.index') }}" class="btn-secondary h-9 px-3.5 text-xs">
                        Reset Filter
                    </a>
                @endif
                <button type="submit" class="btn-primary h-9 px-4 text-xs">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="surface-card mt-8 p-12 text-center">
            <p class="text-base font-medium text-neutral-900">Produk tidak ditemukan</p>
            <p class="mt-1 text-sm text-neutral-600">Coba ubah kata kunci pencarian atau longgarkan filter harga Anda.</p>
            <a href="{{ route('catalog.index') }}" class="btn-secondary mt-5">Lihat Semua Produk</a>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
@endsection
