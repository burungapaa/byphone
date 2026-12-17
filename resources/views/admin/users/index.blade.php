@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama atau email" class="input-field h-10 w-56">
            <select name="role" class="input-field h-10 w-44">
                <option value="">Semua Peran</option>
                @foreach ($roles as $key => $label)
                    <option value="{{ $key }}" @selected($role === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary h-10 px-4">Filter</button>
        </form>

        <a href="{{ route('admin.users.create') }}" class="btn-primary h-10">
            Tambah Pengguna
        </a>
    </div>

    <div class="surface-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-neutral-200 bg-neutral-50/70 text-xs font-medium text-neutral-500">
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Nomor HP</th>
                        <th class="px-4 py-3.5">Peran</th>
                        <th class="px-4 py-3.5 text-right">Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-neutral-50/60">
                            <td class="px-5 py-3.5 font-medium text-neutral-900">{{ $user->name }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-neutral-700">{{ $user->email }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-neutral-600">{{ $user->phone ?: '-' }}</td>
                            <td class="px-4 py-3.5">
                                @if ($user->isAdmin())
                                    <span class="rounded-md border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-900">
                                        Administrator
                                    </span>
                                @else
                                    <span class="rounded-md border border-neutral-200 bg-neutral-50 px-2.5 py-0.5 text-xs font-medium text-neutral-700">
                                        Pelanggan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-neutral-900 tabular-nums">{{ $user->orders_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-medium text-brand hover:text-brand-hover">
                                        Edit
                                    </a>
                                    @if ($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-neutral-500">
                                Tidak ada pengguna yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
