@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
    
    <nav class="mb-6 flex items-center gap-2 text-xs text-neutral-500" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-neutral-900">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}" class="hover:text-neutral-900">
            {{ $product->category?->name ?? 'Katalog' }}
        </a>
        <span>/</span>
        <span class="truncate text-neutral-900">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-12">
        
        <div class="lg:col-span-6">
            <div class="surface-card p-6">
                <div class="flex items-center justify-center rounded-xl bg-neutral-100 p-8">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="aspect-[4/3] w-full max-w-md object-contain">
                </div>
            </div>
        </div>

        <div class="lg:col-span-6">
            <div class="surface-card p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <a href="{{ route('catalog.index', ['category' => $product->category?->slug]) }}"
                        class="text-xs font-medium text-brand hover:text-brand-hover">
                        {{ $product->category?->name }}
                    </a>

                    @if ($product->stock === 0)
                        <span class="rounded-md border border-red-200 bg-red-50 px-2.5 py-0.5 text-xs font-medium text-red-700">
                            Stok Habis
                        </span>
                    @elseif ($product->isLowStock())
                        <span class="rounded-md border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-800 tabular-nums">
                            Stok Menipis: {{ $product->stock }} unit
                        </span>
                    @else
                        <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 tabular-nums">
                            Tersedia: {{ $product->stock }} unit
                        </span>
                    @endif
                </div>

                <h1 class="mt-3 text-2xl font-semibold tracking-tight text-neutral-900 sm:text-3xl">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 flex flex-wrap items-baseline gap-3">
                    <p class="text-2xl font-semibold text-neutral-900 tabular-nums">
                        {{ $product->formattedPrice() }}
                    </p>
                    @if ($product->formattedOriginalPrice() !== null)
                        <p class="text-sm text-neutral-400 line-through tabular-nums">
                            {{ $product->formattedOriginalPrice() }}
                        </p>
                        <span class="rounded-md bg-brand-soft px-2 py-0.5 font-mono text-xs font-medium text-brand tabular-nums">
                            Hemat {{ $product->discountPercentage() }}%
                        </span>
                    @endif
                </div>

                <p class="mt-5 text-sm leading-relaxed text-neutral-600">
                    {{ $product->description }}
                </p>

                <div class="mt-6 border-t border-neutral-100 pt-6">
                    @auth
                        @if ($product->stock > 0)
                            <form action="{{ route('cart.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div class="flex flex-wrap items-end gap-3">
                                    <div class="w-28">
                                        <label for="quantity" class="mb-1.5 block text-xs font-medium text-neutral-700">Jumlah</label>
                                        <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}"
                                            min="1" max="{{ $product->stock }}" class="input-field h-11 tabular-nums">
                                    </div>
                                    <button type="submit" class="btn-primary h-11 flex-1">
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                                @error('quantity')
                                    <p class="text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </form>
                        @else
                            <button type="button" disabled class="inline-flex h-11 w-full cursor-not-allowed items-center justify-center rounded-lg bg-neutral-200 px-5 text-sm font-medium text-neutral-500">
                                Stok Saat Ini Habis
                            </button>
                        @endif
                    @else
                        <div class="rounded-xl border border-neutral-200 bg-neutral-50 p-4">
                            <p class="text-sm text-neutral-700">Masuk ke akun BY Phone untuk menambahkan produk ini ke keranjang belanja Anda.</p>
                            <div class="mt-3 flex items-center gap-3">
                                <a href="{{ route('login') }}" class="btn-primary h-9 px-4 text-xs">Masuk</a>
                                <a href="{{ route('register') }}" class="btn-secondary h-9 px-4 text-xs">Daftar Akun</a>
                            </div>
                        </div>
                    @endauth
                </div>

                @if (! empty($product->specs))
                    <div class="mt-8 border-t border-neutral-100 pt-6">
                        <h2 class="text-sm font-semibold text-neutral-900">Spesifikasi Perangkat</h2>
                        <dl class="mt-3 divide-y divide-neutral-100 rounded-xl border border-neutral-200/80 bg-neutral-50/50">
                            @foreach ($product->specs as $label => $value)
                                <div class="flex items-center justify-between gap-4 px-4 py-2.5 text-sm">
                                    <dt class="text-neutral-500">{{ $label }}</dt>
                                    <dd class="text-right font-medium text-neutral-900">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-xl font-semibold tracking-tight text-neutral-900">Produk Serupa Lainnya</h2>
            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
