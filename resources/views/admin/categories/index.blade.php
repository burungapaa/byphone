@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex w-full max-w-sm items-center gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama kategori" class="input-field h-10">
            <button type="submit" class="btn-secondary h-10 px-4">Cari</button>
        </form>
        <a href="{{ route('admin.categories.create') }}" class="btn-primary h-10">
            Tambah Kategori
        </a>
    </div>

    <div class="surface-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-medium text-neutral-500">
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-4 py-3.5">Slug</th>
                        <th class="px-4 py-3.5">Deskripsi</th>
                        <th class="px-4 py-3.5 text-right">Jumlah Produk</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-neutral-50/60">
                            <td class="px-5 py-3.5 font-medium text-neutral-900">{{ $category->name }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-neutral-500">{{ $category->slug }}</td>
                            <td class="px-4 py-3.5 text-neutral-600">{{ $category->description ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-right font-mono text-neutral-900 tabular-nums">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                        onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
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
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-neutral-500">
                                Kategori tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endsection
