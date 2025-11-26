<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak akses request ini
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Rules validasi untuk checkout
     */
    public function rules(): array
    {
        return [
            'shipping_address_id' => 'required|exists:addresses,id',
            'shipping_method' => 'required|string|in:jne,jnt,sicepat,pos',
            'payment_method' => 'required|string|in:admin,bank_transfer,e_wallet',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Pesan error custom
     */
    public function messages(): array
    {
        return [
            'shipping_address_id.required' => 'Silakan pilih alamat pengiriman',
            'shipping_address_id.exists'   => 'Alamat pengiriman tidak valid',
            'shipping_method.required'     => 'Silakan pilih metode pengiriman',
            'shipping_method.in'           => 'Metode pengiriman tidak valid',
            'payment_method.required'      => 'Silakan pilih metode pembayaran',
            'payment_method.in'            => 'Metode pembayaran tidak valid',
            'notes.max'                    => 'Catatan tidak boleh lebih dari 1000 karakter',
        ];
    }

    /**
     * Label atribut biar lebih enak dibaca di error
     */
    public function attributes(): array
    {
        return [
            'shipping_address_id' => 'alamat pengiriman',
            'shipping_method'     => 'metode pengiriman',
            'payment_method'      => 'metode pembayaran',
            'notes'               => 'catatan pesanan',
        ];
    }
}
