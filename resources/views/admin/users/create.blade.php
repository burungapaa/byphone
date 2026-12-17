@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna Baru')

@section('content')
    <div class="max-w-xl">
        <form action="{{ route('admin.users.store') }}" method="POST" class="surface-card p-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-800">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input-field">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-800">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-field">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-neutral-800">Nomor HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="input-field font-mono">
                    @error('phone')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="role" class="mb-1.5 block text-sm font-medium text-neutral-800">Peran Pengguna</label>
                <select id="role" name="role" class="input-field">
                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}" @selected(old('role', \App\Models\User::ROLE_USER) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-800">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="input-field">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-800">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="input-field">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary">Simpan Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
