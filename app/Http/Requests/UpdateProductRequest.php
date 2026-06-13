<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seller_id'   => 'required|exists:users,id',
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'rating'      => 'sometimes|required|numeric|min:0|max:10',
            'category_id' => 'sometimes|required|exists:product_categories,id',
            'file_path'   => 'sometimes|required|string',
            'thumbnail'   => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
        ];
    }

 public function messages(): array
    {
        return [
            'seller_id.required' => 'seller_id wajib disertakan untuk verifikasi kepemilikan.',
            'seller_id.exists'   => 'Seller tidak ditemukan.',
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