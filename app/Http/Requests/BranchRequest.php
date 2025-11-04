<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BranchRequest extends FormRequest
{
    /**
     * Kullanıcı bu isteği yapabilir mi?
     */
    public function authorize(): bool
    {
        return true; // şimdilik herkese izin veriyoruz, sonra role göre değiştirilebilir
    }

    /**
     * Validation kuralları.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'type' => 'required|in:district,city,central',
            'parent_id' => 'nullable|integer|exists:branches,id',
            'location' => 'nullable|string|max:255',
        ];
    }

    /**
     * Hata mesajlarını özelleştirebiliriz.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Şube adı zorunludur.',
            'type.required' => 'Şube tipi belirtilmelidir.',
            'type.in' => 'Şube tipi sadece district, city veya central olabilir.',
            'parent_id.exists' => 'Belirtilen üst şube bulunamadı.',
        ];
    }
}
