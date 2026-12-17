<x-guest-layout title="Masuk">
    <div>
        <h1 class="text-xl font-semibold tracking-tight text-neutral-900">Masuk ke BY Phone</h1>
        <p class="mt-1 text-sm text-neutral-600">Gunakan email dan kata sandi akun Anda.</p>
    </div>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-neutral-800">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                placeholder="nama@email.com" class="input-field">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-neutral-800">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                placeholder="Masukkan kata sandi" class="input-field">
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-neutral-600">
                <input id="remember_me" type="checkbox" name="remember"
                    class="h-4 w-4 rounded border-neutral-300 text-brand focus:ring-brand">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn-primary h-11 w-full">
            Masuk
        </button>
    </form>

    <div class="mt-6 border-t border-neutral-100 pt-5 text-center text-sm text-neutral-600">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="font-medium text-brand hover:text-brand-hover">Daftar sekarang</a>
    </div>
</x-guest-layout>
