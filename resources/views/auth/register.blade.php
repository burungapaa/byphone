<x-guest-layout title="Daftar Akun">
    <div>
        <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Buat Akun BY Phone</h1>
        <p class="mt-1 text-sm text-neutral-600">Daftar untuk berbelanja dan melacak pesanan Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-800">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Contoh: Raka Pratama" class="input-field">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-800">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="nama@email.com" class="input-field">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="mb-1.5 block text-sm font-medium text-neutral-800">Nomor HP</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                placeholder="081234567890" class="input-field font-mono">
            @error('phone')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-800">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                placeholder="Minimal 8 karakter" class="input-field">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-neutral-800">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                placeholder="Ulangi kata sandi" class="input-field">
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary mt-2 h-11 w-full">
            Buat Akun
        </button>
    </form>

    <div class="mt-6 border-t border-neutral-100 pt-5 text-center text-sm text-neutral-600">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-medium text-brand hover:text-brand-hover">Masuk</a>
    </div>
</x-guest-layout>
