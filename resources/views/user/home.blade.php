@extends('layouts.storefront')

@section('title', 'Beranda')

@section('content')
    
    <section
        x-data="{
            active: 0,
            slides: [
                {
                    tag: 'Mewah Titanium',
                    title: 'iPhone 16 Pro Max',
                    subtitle: 'Chip A18 Pro, layar Super Retina XDR 6,9 inci, dan garansi resmi Indonesia.',
                    price: 'Rp 22.499.000',
                    ctaText: 'Lihat Produk',
                    ctaUrl: '{{ route('catalog.index', ['category' => 'iphone']) }}',
                    image: '{{ asset('images/iphone-16-pro-max-256gb.png') }}'
                },
                {
                    tag: 'Lini Mac Apple Silicon',
                    title: 'MacBook Pro 14 M4',
                    subtitle: 'Layar Liquid Retina XDR 120Hz dan memori terpadu 16GB dalam bodi aluminium.',
                    price: 'Rp 27.999.000',
                    ctaText: 'Jelajahi Mac',
                    ctaUrl: '{{ route('catalog.index', ['category' => 'mac']) }}',
                    image: '{{ asset('images/macbook-pro-14-m4-512gb.png') }}'
                },
                {
                    tag: 'Audio & Wearable',
                    title: 'AirPods Pro 2 USB-C dan Watch Series 10',
                    subtitle: 'Peredam bising aktif adaptif dan pelacakan kebugaran harian yang akurat.',
                    price: 'Mulai Rp 3.899.000',
                    ctaText: 'Lihat Aksesori Audio',
                    ctaUrl: '{{ route('catalog.index', ['category' => 'airpods']) }}',
                    image: '{{ asset('images/airpods-pro-2-usb-c.png') }}'
                }
            ]
        }"
        class="surface-card overflow-hidden">
        <div class="grid items-center gap-8 p-6 sm:p-10 lg:grid-cols-12 lg:p-12">
            <div class="lg:col-span-6">
                <p class="text-xs font-medium text-brand" x-text="slides[active].tag"></p>
                <h1 class="mt-3 text-3xl font-medium tracking-tight text-neutral-900 sm:text-4xl lg:text-[42px] lg:leading-[1.12]"
                    x-text="slides[active].title"></h1>
                <p class="mt-4 max-w-lg text-base leading-relaxed text-neutral-600"
                    x-text="slides[active].subtitle"></p>

                <p class="mt-6 font-mono text-lg font-medium text-neutral-900 tabular-nums"
                    x-text="slides[active].price"></p>

                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <a :href="slides[active].ctaUrl" class="btn-primary h-11 px-6">
                        <span x-text="slides[active].ctaText"></span>
                    </a>
                    <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-neutral-700 transition-colors hover:text-neutral-900">
                        Semua Katalog
                    </a>
                </div>

                <div class="mt-8 flex items-center gap-2 border-t border-neutral-100 pt-6">
                    <template x-for="(slide, idx) in slides" :key="idx">
                        <button type="button" @click="active = idx"
                            :class="active === idx ? 'bg-neutral-900 text-white' : 'bg-neutral-100 text-neutral-600 hover:bg-neutral-200'"
                            class="h-8 rounded-md px-3 font-mono text-xs font-medium transition-colors tabular-nums"
                            x-text="'0' + (idx + 1)">
                        </button>
                    </template>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="flex items-center justify-center rounded-xl bg-neutral-100 p-6 sm:p-8">
                    <img :src="slides[active].image" :alt="slides[active].title"
                        class="aspect-[4/3] w-full max-w-md object-contain">
                </div>
            </div>
        </div>
    </section>

    <section class="mt-14">
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-xl font-semibold tracking-tight text-neutral-900">Kategori Produk</h2>
            <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">
                Lihat semua
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                    class="surface-card flex flex-col justify-between p-5 transition-colors hover:border-neutral-300 hover:bg-neutral-50/60">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-neutral-100 text-neutral-800">
                        <x-category-icon :slug="$category->slug" class="h-5 w-5" />
                    </div>
                    <div class="mt-4">
                        <p class="text-sm font-semibold text-neutral-900">{{ $category->name }}</p>
                        <p class="mt-0.5 font-mono text-xs text-neutral-500 tabular-nums">{{ $category->products_count }} produk</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-14">
        <div class="flex items-baseline justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-neutral-900">Produk Terbaru</h2>
                <p class="mt-1 text-sm text-neutral-600">Perangkat terbaru yang tersedia untuk pengiriman hari ini.</p>
            </div>
            <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="text-sm font-medium text-brand hover:text-brand-hover">
                Jelajahi katalog
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <section class="mt-14">
        <div class="flex items-baseline justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-neutral-900">Produk Terlaris</h2>
                <p class="mt-1 text-sm text-neutral-600">Pilihan favorit pelanggan BY Phone bulan ini.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">
                Semua produk
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($bestSellingProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
@endsection
