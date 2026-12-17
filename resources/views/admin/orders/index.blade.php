@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola Pesanan')

@section('content')
    <form action="{{ route('admin.orders.index') }}" method="GET" class="surface-card p-4">
        <div class="flex flex-wrap items-center gap-3">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari kode pesanan atau nama pelanggan"
                class="input-field h-10 max-w-sm">

            <select name="status" class="input-field h-10 w-52">
                <option value="">Semua Status</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary h-10 px-4">Filter</button>

            @if ($search !== '' || $status !== '')
                <a href="{{ route('admin.orders.index') }}" class="btn-secondary h-10 px-3">Reset</a>
            @endif
        </div>
    </form>

    <div class="surface-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-medium text-neutral-500">
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Pembayaran</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Total</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-neutral-50/60">
                            <td class="px-5 py-3.5 font-mono text-xs font-semibold text-neutral-900">{{ $order->order_code }}</td>
                            <td class="px-4 py-3.5">
                                <p class="font-medium text-neutral-900">{{ $order->user?->name ?? '-' }}</p>
                                <p class="text-xs text-neutral-500">{{ $order->user?->email ?? '-' }} &middot; {{ $order->items_count }} item</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-neutral-700">{{ $order->paymentMethodLabel() }}</td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono font-medium text-neutral-900 tabular-nums">
                                {{ $order->formattedTotal() }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-neutral-600">
                                {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-neutral-500">
                                Belum ada pesanan yang cocok dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
