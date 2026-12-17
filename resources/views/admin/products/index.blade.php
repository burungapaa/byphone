@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-neutral-600">
            Total <span class="font-mono font-medium text-neutral-900 tabular-nums">{{ $products->total() }}</span> produk terdaftar.
        </p>
        <a href="{{ route('admin.products.create') }}" class="btn-primary h-10">
            Tambah Produk
        </a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="surface-card mt-5 p-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama produk" class="input-field h-10">

            <select name="category" class="input-field h-10">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="stock" class="input-field h-10">
                @foreach ($stockOptions as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['stock'] ?? '') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="btn-primary h-10 flex-1">Filter</button>
                @if (collect($filters)->filter()->isNotEmpty())
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary h-10 px-3">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="surface-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-medium text-neutral-500">
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5 text-right">Harga</th>
                        <th class="px-4 py-3.5 text-right">Stok</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-neutral-50/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"
                                        class="h-11 w-14 shrink-0 rounded-lg border border-neutral-200 bg-neutral-100 object-contain p-1">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-neutral-900">{{ $product->name }}</p>
                                        <p class="truncate font-mono text-xs text-neutral-500">{{ $product->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-neutral-700">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-right font-mono font-medium text-neutral-900 tabular-nums">
                                {{ $product->formattedPrice() }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono tabular-nums">
                                <span class="{{ $product->stock < \App\Models\Product::LOW_STOCK_THRESHOLD ? 'font-semibold text-red-600' : 'text-neutral-800' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if ($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md border border-neutral-200 bg-neutral-100 px-2 py-0.5 text-xs font-medium text-neutral-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-neutral-500">
                                Tidak ada produk yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
