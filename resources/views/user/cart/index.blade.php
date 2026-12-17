@extends('layouts.storefront')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Keranjang Belanja</h1>
            <p class="mt-1 text-sm text-neutral-600">Tinjau perangkat pilihan Anda sebelum melanjutkan ke checkout.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">
            Lanjut belanja &rarr;
        </a>
    </div>

    @if ($cartItems->isEmpty())
        <div class="surface-card mt-8 p-12 text-center">
            <p class="text-base font-medium text-neutral-900">Keranjang belanja Anda masih kosong</p>
            <p class="mt-1 text-sm text-neutral-600">Jelajahi katalog iPhone, MacBook, iPad, dan aksesori resmi di BY Phone.</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-6">Jelajahi Katalog</a>
        </div>
    @else
        <div class="mt-8 grid gap-8 lg:grid-cols-12">
            
            <div class="space-y-4 lg:col-span-8">
                @foreach ($cartItems as $item)
                    @php
                        $product = $item->product;
                    @endphp
                    <div class="surface-card flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                        <div class="flex items-center gap-4">
                            <a href="{{ $product ? route('catalog.show', $product) : '#' }}"
                                class="flex h-20 w-24 shrink-0 items-center justify-center rounded-xl bg-neutral-100 p-2">
                                <img src="{{ $product ? $product->imageUrl() : asset('images/product-placeholder.svg') }}"
                                    alt="{{ $product?->name ?? 'Produk' }}" class="h-full w-full object-contain">
                            </a>

                            <div>
                                <p class="text-xs text-neutral-500">{{ $product?->category?->name ?? 'Perangkat' }}</p>
                                <h2 class="mt-0.5 text-base font-medium text-neutral-900">
                                    @if ($product)
                                        <a href="{{ route('catalog.show', $product) }}" class="hover:text-brand">{{ $product->name }}</a>
                                    @else
                                        <span>Produk tidak tersedia</span>
                                    @endif
                                </h2>
                                <p class="mt-1 font-mono text-sm font-medium text-neutral-700 tabular-nums">
                                    {{ $product ? $product->formattedPrice() : 'Rp 0' }}
                                </p>
                                @if ($product)
                                    <p class="mt-0.5 text-xs text-neutral-500 tabular-nums">Stok tersedia: {{ $product->stock }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-neutral-100 pt-3 sm:border-t-0 sm:pt-0">
                            
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $item->id }}" class="sr-only">Jumlah</label>
                                <input id="qty-{{ $item->id }}" type="number" name="quantity"
                                    value="{{ old('quantity', $item->quantity) }}" min="1" max="{{ $product?->stock ?? 1 }}"
                                    class="h-9 w-20 rounded-lg border border-neutral-200 px-2.5 text-center text-sm tabular-nums focus:border-brand focus:outline-none">
                                <button type="submit" class="btn-secondary h-9 px-3 text-xs">
                                    Perbarui
                                </button>
                            </form>

                            <div class="text-right">
                                <p class="text-xs text-neutral-500">Subtotal</p>
                                <p class="font-mono text-sm font-semibold text-neutral-900 tabular-nums">
                                    {{ \App\Models\Product::formatRupiah($item->subtotal()) }}
                                </p>
                            </div>

                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg p-2 text-neutral-500 transition-colors hover:bg-red-50 hover:text-red-600" title="Hapus item">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-4">
                <div class="surface-card sticky top-24 p-6">
                    <h2 class="text-base font-semibold text-neutral-900">Ringkasan Pesanan</h2>
                    <dl class="mt-4 space-y-3 border-b border-neutral-100 pb-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Total Item</dt>
                            <dd class="font-mono font-medium text-neutral-900 tabular-nums">
                                {{ $cartItems->sum('quantity') }} unit
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neutral-600">Biaya Pengiriman</dt>
                            <dd class="font-medium text-emerald-700">Gratis (Asuransi Resmi)</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex items-baseline justify-between">
                        <span class="text-sm font-medium text-neutral-700">Total Tagihan</span>
                        <span class="font-mono text-xl font-semibold text-neutral-900 tabular-nums">
                            {{ \App\Models\Product::formatRupiah($totalPrice) }}
                        </span>
                    </div>

                    <a href="{{ route('checkout.create') }}" class="btn-primary mt-6 h-11 w-full">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection
