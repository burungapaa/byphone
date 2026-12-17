@extends('layouts.storefront')

@section('title', 'Profil Akun')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-neutral-900">Pengaturan Profil</h1>
            <p class="mt-1 text-sm text-neutral-600">Kelola informasi pribadi dan keamanan kata sandi akun BY Phone Anda.</p>
        </div>

        <section class="surface-card p-6 sm:p-8">
            <h2 class="text-base font-semibold text-neutral-900">Informasi Akun</h2>
            <p class="mt-1 text-sm text-neutral-600">Perbarui nama, alamat email, dan nomor telepon kontak Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-800">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-field">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-800">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-field">
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-neutral-800">Nomor HP</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-field font-mono">
                        @error('phone')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>

        <section class="surface-card p-6 sm:p-8">
            <h2 class="text-base font-semibold text-neutral-900">Ubah Kata Sandi</h2>
            <p class="mt-1 text-sm text-neutral-600">Pastikan akun Anda menggunakan kata sandi minimal 8 karakter.</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="update_password_current_password" class="mb-1.5 block text-sm font-medium text-neutral-800">Kata Sandi Saat Ini</label>
                    <input id="update_password_current_password" type="password" name="current_password" required class="input-field">
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="mt-1.5 text-xs text-red-600">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="update_password_password" class="mb-1.5 block text-sm font-medium text-neutral-800">Kata Sandi Baru</label>
                        <input id="update_password_password" type="password" name="password" required class="input-field">
                        @if ($errors->updatePassword->has('password'))
                            <p class="mt-1.5 text-xs text-red-600">{{ $errors->updatePassword->first('password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="update_password_password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-800">Konfirmasi Kata Sandi Baru</label>
                        <input id="update_password_password_confirmation" type="password" name="password_confirmation" required class="input-field">
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <p class="mt-1.5 text-xs text-red-600">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                        @endif
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
                </div>
            </form>
        </section>
    </div>
@endsection
