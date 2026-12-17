@props(['product'])

@php
    $discount = $product->discountPercentage();
    $originalPrice = $product->formattedOriginalPrice();
@endphp

<article class="group flex flex-col justify-between rounded-2xl border border-neutral-200/80 bg-white p-4 shadow-[0_1px_2px_rgba(0,0,0,0.04)] transition-colors duration-150 ease-smooth hover:border-neutral-300">
    <div>
        <a href="{{ route('catalog.show', $product) }}" class="relative block overflow-hidden rounded-xl bg-neutral-100">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                class="aspect-[4/3] w-full object-contain p-3 transition-transform duration-300 ease-smooth group-hover:scale-[1.02]" loading="lazy">

            @if ($discount !== null)
                <span class="absolute left-3 top-3 rounded-md bg-brand px-2 py-0.5 font-mono text-xs font-medium text-white tabular-nums">
                    -{{ $discount }}%
                </span>
            @endif

            @if ($product->stock === 0)
                <span class="absolute right-3 top-3 rounded-md border border-red-200 bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">
                    Habis
                </span>
            @elseif ($product->isLowStock())
                <span class="absolute right-3 top-3 rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-800 tabular-nums">
                    Sisa {{ $product->stock }}
                </span>
            @endif
        </a>

        <div class="mt-4">
            <p class="text-xs font-medium text-neutral-500">
                {{ $product->category?->name ?? 'Perangkat' }}
            </p>
            <h3 class="mt-1 line-clamp-2 text-[15px] font-medium leading-snug text-neutral-900">
                <a href="{{ route('catalog.show', $product) }}" class="transition-colors hover:text-brand">
                    {{ $product->name }}
                </a>
            </h3>
        </div>
    </div>

    <div class="mt-4 border-t border-neutral-100 pt-3">
        <div class="flex items-baseline justify-between gap-2">
            <div>
                <p class="text-base font-semibold text-neutral-900 tabular-nums">
                    {{ $product->formattedPrice() }}
                </p>
                @if ($originalPrice !== null)
                    <p class="text-xs text-neutral-400 line-through tabular-nums">
                        {{ $originalPrice }}
                    </p>
                @endif
            </div>

            <a href="{{ route('catalog.show', $product) }}"
                class="inline-flex h-8 items-center rounded-lg border border-neutral-200 bg-neutral-50 px-3 text-xs font-medium text-neutral-800 transition-colors hover:border-neutral-300 hover:bg-neutral-100">
                Detail
            </a>
        </div>
    </div>
</article>
