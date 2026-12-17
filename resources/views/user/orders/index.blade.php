@extends('layouts.storefront')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Riwayat Pesanan</h1>
            <p class="mt-1 text-sm text-neutral-600">Pantau status pembayaran dan pengiriman perangkat Anda.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-sm font-medium text-brand hover:text-brand-hover">
            Belanja lagi &rarr;
        </a>
    </div>

    @if ($orders->isEmpty())
        <div class="surface-card mt-8 p-12 text-center">
            <p class="text-base font-medium text-neutral-900">Belum ada riwayat pesanan</p>
            <p class="mt-1 text-sm text-neutral-600">Pesanan yang Anda buat akan muncul secara otomatis di halaman ini.</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-6">Jelajahi Produk</a>
        </div>
    @else
        <div class="mt-6 space-y-4">
            @foreach ($orders as $order)
                <div class="surface-card p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-neutral-100 pb-4">
                        <div class="flex flex-wrap items-center gap-4">
                            <div>
                                <p class="text-xs text-neutral-500">Kode Pesanan</p>
                                <p class="font-mono text-sm font-semibold text-neutral-900">{{ $order->order_code }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-neutral-500">Tanggal</p>
                                <p class="text-sm text-neutral-800">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-neutral-500">Pembayaran</p>
                                <p class="text-sm text-neutral-800">{{ $order->paymentMethodLabel() }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$order->status" />
                            <a href="{{ route('orders.show', $order) }}" class="btn-secondary h-9 px-3.5 text-xs">
                                Detail Pesanan
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div class="space-y-1 text-sm text-neutral-700">
                            @foreach ($order->items->take(2) as $item)
                                <p>
                                    {{ $item->product?->name ?? 'Produk' }}
                                    <span class="font-mono text-xs text-neutral-500 tabular-nums">&times;{{ $item->quantity }}</span>
                                </p>
                            @endforeach
                            @if ($order->items->count() > 2)
                                <p class="text-xs text-neutral-500">+{{ $order->items->count() - 2 }} produk lainnya</p>
                            @endif
                        </div>

                        <div class="text-left sm:text-right">
                            <p class="text-xs text-neutral-500">Total Tagihan</p>
                            <p class="font-mono text-lg font-semibold text-neutral-900 tabular-nums">
                                {{ $order->formattedTotal() }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
@endsection
