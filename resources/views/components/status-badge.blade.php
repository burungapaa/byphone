@props(['status'])

@php
    $styles = [
        'pending' => ['dot' => 'bg-amber-500', 'text' => 'text-amber-800', 'bg' => 'bg-amber-50 border-amber-200', 'label' => 'Menunggu Pembayaran'],
        'paid' => ['dot' => 'bg-brand', 'text' => 'text-blue-900', 'bg' => 'bg-blue-50 border-blue-200', 'label' => 'Sudah Dibayar'],
        'shipped' => ['dot' => 'bg-indigo-500', 'text' => 'text-indigo-900', 'bg' => 'bg-indigo-50 border-indigo-200', 'label' => 'Dikirim'],
        'done' => ['dot' => 'bg-emerald-600', 'text' => 'text-emerald-900', 'bg' => 'bg-emerald-50 border-emerald-200', 'label' => 'Selesai'],
        'cancelled' => ['dot' => 'bg-red-600', 'text' => 'text-red-900', 'bg' => 'bg-red-50 border-red-200', 'label' => 'Dibatalkan'],
    ];
    $current = $styles[$status] ?? ['dot' => 'bg-neutral-500', 'text' => 'text-neutral-700', 'bg' => 'bg-neutral-100 border-neutral-200', 'label' => ucfirst((string) $status)];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 text-xs font-medium {{ $current['bg'] }} {{ $current['text'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $current['dot'] }}"></span>
    {{ $current['label'] }}
</span>
