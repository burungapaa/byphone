<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'address' => ['required', 'string', 'min:15', 'max:500'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.min' => 'Mohon isi alamat lengkap minimal 15 karakter (jalan, nomor, kecamatan, kota, kode pos).',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
            'notes.max' => 'Catatan pengiriman maksimal 300 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'address' => 'alamat pengiriman',
            'payment_method' => 'metode pembayaran',
            'notes' => 'catatan pesanan',
        ];
    }
}
