<?php

// ============================================================
// FILE: app/Http/Requests/StoreProductRequest.php
// Dibuat dengan: php artisan make:request StoreProductRequest
// ============================================================
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'rating'      => 'required|numeric|min:0|max:10',
            'category_id' => 'required|exists:product_categories,id',
            'file_path'   => 'required|string',
            'thumbnail'   => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
            'seller_id'   => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul produk wajib diisi.',
            'price.min'            => 'Harga tidak boleh negatif.',
            'rating.max'           => 'Rating maksimal adalah 10.',
            'category_id.exists'   => 'Kategori yang dipilih tidak ditemukan.',
            'seller_id.exists'     => 'Seller tidak ditemukan.',
        ];
    }

    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422)
        );
    }
}
