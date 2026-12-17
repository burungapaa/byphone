@php
    $existingSpecs = [];
    $oldKeys = old('spec_keys');
    $oldVals = old('spec_values');
    if (is_array($oldKeys)) {
        foreach ($oldKeys as $idx => $key) {
            $existingSpecs[] = ['key' => (string) $key, 'value' => (string) ($oldVals[$idx] ?? '')];
        }
    } elseif (isset($product) && is_array($product->specs) && count($product->specs) > 0) {
        foreach ($product->specs as $key => $val) {
            $existingSpecs[] = ['key' => (string) $key, 'value' => (string) $val];
        }
    } else {
        $existingSpecs = [
            ['key' => 'Chip', 'value' => ''],
            ['key' => 'Storage', 'value' => ''],
            ['key' => 'Warna', 'value' => ''],
        ];
    }
@endphp

<div class="grid gap-6 lg:grid-cols-12">
    <div class="space-y-5 lg:col-span-8">
        <div class="surface-card p-6 space-y-4">
            <h2 class="text-base font-semibold text-neutral-900">Informasi Utama</h2>

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-neutral-800">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                    placeholder="Contoh: iPhone 16 Pro 256GB" class="input-field">
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="mb-1.5 block text-sm font-medium text-neutral-800">Kategori</label>
                    <select id="category_id" name="category_id" class="input-field">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="mb-1.5 block text-sm font-medium text-neutral-800">Jumlah Stok</label>
                    <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 10) }}"
                        class="input-field tabular-nums">
                    @error('stock')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="mb-1.5 block text-sm font-medium text-neutral-800">Harga Jual (Rp)</label>
                    <input id="price" type="number" name="price" min="0" value="{{ old('price', $product->price ?? '') }}"
                        placeholder="15999000" class="input-field tabular-nums">
                    @error('price')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="original_price" class="mb-1.5 block text-sm font-medium text-neutral-800">Harga Coret / Normal (Opsional)</label>
                    <input id="original_price" type="number" name="original_price" min="0"
                        value="{{ old('original_price', $product->original_price ?? '') }}"
                        placeholder="16999000" class="input-field tabular-nums">
                    @error('original_price')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-neutral-800">Deskripsi Produk</label>
                <textarea id="description" name="description" rows="4" class="input-field"
                    placeholder="Jelaskan keunggulan utama perangkat dan kelengkapan dalam kotak">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="surface-card p-6" x-data='{ rows: @json($existingSpecs) }'>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-neutral-900">Spesifikasi Teknis (JSON)</h2>
                    <p class="mt-0.5 text-xs text-neutral-500">Disimpan sebagai kolom array JSON pada produk.</p>
                </div>
                <button type="button" @click="rows.push({ key: '', value: '' })" class="btn-secondary h-8 px-3 text-xs">
                    Tambah Baris
                </button>
            </div>

            <div class="mt-4 space-y-2.5">
                <template x-for="(row, index) in rows" :key="index">
                    <div class="flex items-center gap-2.5">
                        <input type="text" name="spec_keys[]" x-model="row.key" placeholder="Nama (mis. RAM)" class="input-field h-9">
                        <input type="text" name="spec_values[]" x-model="row.value" placeholder="Nilai (mis. 8GB)" class="input-field h-9">
                        <button type="button" @click="rows.splice(index, 1)"
                            class="h-9 rounded-lg border border-neutral-200 px-3 text-xs text-neutral-600 hover:bg-red-50 hover:text-red-600">
                            Hapus
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="space-y-5 lg:col-span-4">
        <div class="surface-card p-6 space-y-4">
            <h2 class="text-base font-semibold text-neutral-900">Gambar Produk</h2>

            @if (isset($product))
                <div class="rounded-xl bg-neutral-100 p-4">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="aspect-[4/3] w-full object-contain">
                </div>
            @endif

            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-neutral-800">
                    {{ isset($product) ? 'Ganti Gambar (JPG/PNG/WebP, maks. 2MB)' : 'Unggah Gambar (JPG/PNG/WebP, maks. 2MB)' }}
                </label>
                <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-xs text-neutral-600 file:mr-3 file:rounded-lg file:border file:border-neutral-200 file:bg-neutral-50 file:px-3 file:py-2 file:text-xs file:font-medium file:text-neutral-800 hover:file:bg-neutral-100">
                @error('image')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="surface-card p-6 space-y-4">
            <h2 class="text-base font-semibold text-neutral-900">Visibilitas Katalog</h2>
            <label class="flex items-center gap-2.5 text-sm text-neutral-800">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                    @checked((bool) old('is_active', $product->is_active ?? true))
                    class="h-4 w-4 rounded border-neutral-300 text-brand focus:ring-brand">
                <span>Tampilkan produk di toko</span>
            </label>

            <div class="border-t border-neutral-100 pt-4 space-y-2.5">
                <button type="submit" class="btn-primary h-10 w-full">
                    {{ isset($product) ? 'Simpan Perubahan' : 'Simpan Produk' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary h-10 w-full">
                    Batal
                </a>
            </div>
        </div>
    </div>
</div>
