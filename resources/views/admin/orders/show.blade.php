@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code)
@section('page_title', 'Detail Pesanan: ' . $order->order_code)

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-neutral-600 hover:text-neutral-900">
            &larr; Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        
        <div class="space-y-6 lg:col-span-8">
            <div class="surface-card p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-neutral-100 pb-4">
                    <div>
                        <p class="font-mono text-lg font-semibold text-neutral-900">{{ $order->order_code }}</p>
                        <p class="text-xs text-neutral-500">Dibuat {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <x-status-badge :status="$order->status" />
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-neutral-200 text-xs font-medium text-neutral-500">
                                <th class="py-3 pr-4">Produk</th>
                                <th class="px-4 py-3 text-right">Harga</th>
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

                <div class="mt-5 flex items-baseline justify-between border-t border-neutral-200 pt-4">
                    <span class="text-sm font-medium text-neutral-700">Total Tagihan</span>
                    <span class="font-mono text-xl font-semibold text-neutral-900 tabular-nums">
                        {{ $order->formattedTotal() }}
                    </span>
                </div>
            </div>

            <div class="surface-card grid gap-6 p-6 sm:grid-cols-2">
                <div>
                    <h2 class="text-xs font-medium text-neutral-500">Pelanggan</h2>
                    <p class="mt-1.5 text-sm font-medium text-neutral-900">{{ $order->user?->name ?? '-' }}</p>
                    <p class="font-mono text-xs text-neutral-600">{{ $order->user?->email ?? '-' }}</p>
                    <p class="font-mono text-xs text-neutral-600">{{ $order->user?->phone ?: '-' }}</p>
                </div>

                <div>
                    <h2 class="text-xs font-medium text-neutral-500">Pengiriman & Pembayaran</h2>
                    <p class="mt-1.5 text-sm text-neutral-900">{{ $order->address }}</p>
                    <p class="mt-2 text-xs font-medium text-neutral-700">Metode: {{ $order->paymentMethodLabel() }}</p>
                    @if ($order->notes)
                        <p class="mt-1 text-xs text-neutral-500">Catatan: {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="surface-card p-6 space-y-4">
                @csrf
                @method('PATCH')

                <h2 class="text-base font-semibold text-neutral-900">Perbarui Status Pesanan</h2>
                <p class="text-xs leading-relaxed text-neutral-600">
                    Jika status diubah menjadi Dibatalkan, stok produk akan otomatis dikembalikan ke inventaris.
                </p>

                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-neutral-800">Status Baru</label>
                    <select id="status" name="status" class="input-field">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $order->status) === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary h-10 w-full">
                    Simpan Status
                </button>
            </form>
        </div>
    </div>
@endsection
