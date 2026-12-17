@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="surface-card p-5">
            <p class="text-xs font-medium text-neutral-500">Total Pendapatan</p>
            <p class="mt-2 font-mono text-2xl font-semibold text-neutral-900 tabular-nums">
                {{ \App\Models\Product::formatRupiah($totalRevenue) }}
            </p>
            <p class="mt-2 text-xs text-neutral-500">Pesanan aktif (non-batal)</p>
        </div>

        <div class="surface-card p-5">
            <p class="text-xs font-medium text-neutral-500">Total Pesanan</p>
            <p class="mt-2 font-mono text-2xl font-semibold text-neutral-900 tabular-nums">
                {{ number_format($totalOrders, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-amber-700 tabular-nums">{{ $pendingOrdersCount }} menunggu pembayaran</p>
        </div>

        <div class="surface-card p-5">
            <p class="text-xs font-medium text-neutral-500">Total Produk</p>
            <p class="mt-2 font-mono text-2xl font-semibold text-neutral-900 tabular-nums">
                {{ number_format($totalProducts, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-neutral-500">Katalog terdaftar</p>
        </div>

        <div class="surface-card p-5">
            <p class="text-xs font-medium text-neutral-500">Pelanggan Terdaftar</p>
            <p class="mt-2 font-mono text-2xl font-semibold text-neutral-900 tabular-nums">
                {{ number_format($totalUsers, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-neutral-500">Akun pengguna aktif</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <section class="surface-card lg:col-span-8">
            <div class="flex items-center justify-between border-b border-neutral-100 px-5 py-4">
                <h2 class="text-base font-semibold text-neutral-900">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-neutral-100 text-xs font-medium text-neutral-500">
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-neutral-50/70">
                                <td class="px-5 py-3.5 font-mono text-xs font-medium text-neutral-900">
                                    {{ $order->order_code }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-neutral-900">{{ $order->user?->name ?? '-' }}</p>
                                    <p class="text-xs text-neutral-500">{{ $order->items_count }} item</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-status-badge :status="$order->status" />
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono font-medium text-neutral-900 tabular-nums">
                                    {{ $order->formattedTotal() }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-neutral-500">
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="surface-card lg:col-span-4">
            <div class="flex items-center justify-between border-b border-neutral-100 px-5 py-4">
                <h2 class="text-base font-semibold text-neutral-900">Stok Menipis</h2>
                <a href="{{ route('admin.products.index', ['stock' => 'low_stock']) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                    Filter stok
                </a>
            </div>

            <ul class="divide-y divide-neutral-100 px-5">
                @forelse ($lowStockProducts as $product)
                    <li class="flex items-center justify-between gap-3 py-3.5">
                        <div class="min-w-0">
                            <a href="{{ route('admin.products.edit', $product) }}" class="block truncate text-sm font-medium text-neutral-900 hover:text-brand">
                                {{ $product->name }}
                            </a>
                            <p class="text-xs text-neutral-500">{{ $product->category?->name ?? '-' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md border px-2 py-0.5 font-mono text-xs font-medium tabular-nums {{ $product->stock === 0 ? 'border-red-200 bg-red-50 text-red-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                            {{ $product->stock }} unit
                        </span>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-neutral-500">
                        Semua stok produk dalam kondisi aman.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
