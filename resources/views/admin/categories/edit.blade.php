@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori: ' . $category->name)

@section('content')
    <div class="max-w-xl">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="surface-card p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-800">Nama Kategori</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" class="input-field">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-neutral-800">Deskripsi (Opsional)</label>
                <textarea id="description" name="description" rows="3" class="input-field">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
