@extends('layouts.storefront')

@section('title', 'Checkout')

@section('content')
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Checkout Pesanan</h1>
        <p class="mt-1 text-sm text-neutral-600">Lengkapi alamat pengiriman dan pilih metode pembayaran Anda.</p>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="mt-8 grid gap-8 lg:grid-cols-12">
        @csrf

        <div class="space-y-6 lg:col-span-7">
            <div class="surface-card p-6">
                <h2 class="text-base font-semibold text-neutral-900">Informasi Pengiriman</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-neutral-500">Nama Penerima</p>
                        <p class="mt-1 text-sm font-medium text-neutral-900">{{ Auth::user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-neutral-500">Nomor HP</p>
                        <p class="mt-1 font-mono text-sm font-medium text-neutral-900">{{ Auth::user()->phone ?: '-' }}</p>
                    </div>
                </div>

                <div class="mt-5">
                    <label for="address" class="mb-1.5 block text-sm font-medium text-neutral-800">Alamat Pengiriman Lengkap</label>
                    <textarea id="address" name="address" rows="3" placeholder="Nama jalan, nomor rumah/gedung, kecamatan, kota, kode pos"
                        class="input-field">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label for="notes" class="mb-1.5 block text-sm font-medium text-neutral-800">Catatan Pengiriman (Opsional)</label>
                    <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Titipkan ke resepsionis lobi"
                        class="input-field">
                    @error('notes')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="surface-card p-6">
                <h2 class="text-base font-semibold text-neutral-900">Metode Pembayaran</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($paymentMethods as $code => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-neutral-200 p-3.5 transition-colors hover:bg-neutral-50 has-[:checked]:border-brand has-[:checked]:bg-brand-soft/40">
                            <input type="radio" name="payment_method" value="{{ $code }}"
                                @checked(old('payment_method', array_key_first($paymentMethods)) === $code)
                                class="h-4 w-4 border-neutral-300 text-brand focus:ring-brand">
                            <span class="text-sm font-medium text-neutral-800">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="surface-card sticky top-24 p-6">
                <h2 class="text-base font-semibold text-neutral-900">Ringkasan Produk</h2>

                <ul class="mt-4 divide-y divide-neutral-100">
                    @foreach ($cartItems as $item)
                        <li class="flex items-start justify-between gap-3 py-3 text-sm">
                            <div>
                                <p class="font-medium text-neutral-900">{{ $item->product->name }}</p>
                                <p class="mt-0.5 font-mono text-xs text-neutral-500 tabular-nums">
                                    {{ $item->quantity }} &times; {{ $item->product->formattedPrice() }}
                                </p>
                            </div>
                            <p class="shrink-0 font-mono font-medium text-neutral-900 tabular-nums">
                                {{ \App\Models\Product::formatRupiah($item->subtotal()) }}
                            </p>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 border-t border-neutral-200 pt-4">
                    <div class="flex items-baseline justify-between">
                        <span class="text-sm font-medium text-neutral-700">Total Pembayaran</span>
                        <span class="font-mono text-xl font-semibold text-neutral-900 tabular-nums">
                            {{ \App\Models\Product::formatRupiah($totalPrice) }}
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn-primary mt-6 h-11 w-full">
                    Buat Pesanan Sekarang
                </button>
                <a href="{{ route('cart.index') }}" class="btn-secondary mt-2.5 h-10 w-full">
                    Kembali ke Keranjang
                </a>
            </div>
        </div>
    </form>
@endsection
