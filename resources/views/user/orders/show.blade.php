@extends('layouts.storefront')

@section('title', 'Detail Pesanan ' . $order->order_code)

@section('content')
    <div class="mb-6">
        <a href="{{ route('orders.index') }}" class="text-sm font-medium text-neutral-600 hover:text-neutral-900">
            &larr; Kembali ke Riwayat Pesanan
        </a>
    </div>

    <div class="surface-card p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-neutral-100 pb-6">
            <div>
                <p class="text-xs font-medium text-neutral-500">Detail Transaksi</p>
                <h1 class="mt-1 font-mono text-2xl font-semibold text-neutral-900">{{ $order->order_code }}</h1>
                <p class="mt-1 text-sm text-neutral-600">Dibuat pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            <x-status-badge :status="$order->status" />
        </div>

        <div class="mt-6 grid gap-6 border-b border-neutral-100 pb-6 sm:grid-cols-2">
            <div>
                <h2 class="text-xs font-medium text-neutral-500">Alamat Pengiriman</h2>
                <p class="mt-1.5 text-sm leading-relaxed text-neutral-900">{{ $order->address }}</p>
                @if ($order->notes)
                    <p class="mt-2 text-xs text-neutral-600">Catatan: {{ $order->notes }}</p>
                @endif
            </div>
            <div>
                <h2 class="text-xs font-medium text-neutral-500">Metode Pembayaran</h2>
                <p class="mt-1.5 text-sm font-medium text-neutral-900">{{ $order->paymentMethodLabel() }}</p>
                <p class="mt-1 text-xs text-neutral-500">Penerima: {{ $order->user?->name }} ({{ $order->user?->phone ?: '-' }})</p>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-sm font-semibold text-neutral-900">Daftar Produk Dipesan</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-neutral-200 text-xs font-medium text-neutral-500">
                            <th class="py-3 pr-4">Produk</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="py-3 pl-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <p class="font-medium text-neutral-900">{{ $item->product?->name ?? 'Produk dihapus' }}</p>
                                    <p class="text-xs text-neutral-500">{{ $item->product?->category?->name ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono text-neutral-700 tabular-nums">
                                    {{ \App\Models\Product::formatRupiah($item->price) }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono text-neutral-700 tabular-nums">
                                    {{ $item->quantity }}
                                </td>
                                <td class="py-3.5 pl-4 text-right font-mono font-medium text-neutral-900 tabular-nums">
                                    {{ \App\Models\Product::formatRupiah($item->subtotal()) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex items-baseline justify-between border-t border-neutral-200 pt-4">
                <span class="text-sm font-medium text-neutral-700">Total Pembayaran</span>
                <span class="font-mono text-xl font-semibold text-neutral-900 tabular-nums">
                    {{ $order->formattedTotal() }}
                </span>
            </div>
        </div>
    </div>
@endsection
