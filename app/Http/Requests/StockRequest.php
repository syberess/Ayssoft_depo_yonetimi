<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // herkes test edebilsin, sonra role bazlı yetki eklenebilir
    }

    public function rules(): array
    {
        return [
            'branch_id'  => 'required|integer|exists:branches,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity'   => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'branch_id.required'  => 'Şube ID zorunludur.',
            'product_id.required' => 'Ürün ID zorunludur.',
            'quantity.required'   => 'Miktar zorunludur.',
            'quantity.min'        => 'Miktar 0’dan küçük olamaz.',
        ];
    }
}
