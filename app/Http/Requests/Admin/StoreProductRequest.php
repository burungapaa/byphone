<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['required', 'string', 'min:10'],
            'price' => ['required', 'integer', 'min:1000'],
            'original_price' => ['nullable', 'integer', 'gt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'spec_keys' => ['nullable', 'array'],
            'spec_keys.*' => ['nullable', 'string', 'max:60'],
            'spec_values' => ['nullable', 'array'],
            'spec_values.*' => ['nullable', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau tidak ditemukan.',
            'name.required' => 'Nama produk wajib diisi.',
            'name.min' => 'Nama produk minimal 3 karakter.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'description.min' => 'Deskripsi produk minimal 10 karakter.',
            'price.required' => 'Harga jual produk wajib diisi.',
            'price.integer' => 'Harga jual harus berupa angka bulat (Rupiah).',
            'price.min' => 'Harga jual minimal Rp 1.000.',
            'original_price.gt' => 'Harga normal (coret) harus lebih tinggi dari harga jual.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar hanya boleh JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'name' => 'nama produk',
            'description' => 'deskripsi produk',
            'price' => 'harga jual',
            'original_price' => 'harga normal',
            'stock' => 'stok',
            'image' => 'gambar produk',
        ];
    }

    public function formattedSpecs(): array
    {
        $keys = (array) $this->input('spec_keys', []);
        $values = (array) $this->input('spec_values', []);
        $specs = [];

        foreach ($keys as $index => $key) {
            $cleanKey = trim((string) $key);
            $cleanVal = trim((string) ($values[$index] ?? ''));
            if ($cleanKey !== '' && $cleanVal !== '') {
                $specs[$cleanKey] = $cleanVal;
            }
        }

        return $specs;
    }
}
