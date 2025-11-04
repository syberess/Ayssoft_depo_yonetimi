<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // şimdilik herkes gönderebilsin, rol kontrolünü service yapıyor
    }

    public function rules(): array
    {
        // store ve update için aynı kuralları kullanabiliriz
        return [
            'name' => 'required|string|max:150',
            'sku' => 'required|string|max:100|unique:products,sku,' . $this->id,
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'branch_id' => 'required|integer|exists:branches,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ürün adı zorunludur.',
            'sku.required' => 'SKU kodu zorunludur.',
            'sku.unique' => 'Bu SKU zaten başka bir ürün için kullanılıyor.',
            'price.required' => 'Fiyat bilgisi zorunludur.',
            'branch_id.required' => 'Ürünü oluşturan şube bilgisi belirtilmelidir.',
            'branch_id.exists' => 'Belirtilen şube bulunamadı.',
        ];
    }
}
