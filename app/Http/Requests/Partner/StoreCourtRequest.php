<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourtRequest extends FormRequest
{
    public function authorize(): bool
    {
        $venue = $this->route('venue');

        return $venue && $this->user()?->can('update', $venue);
    }

    public function rules(): array
    {
        return [
            'sport_category_id' => ['required', 'integer', 'exists:sport_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'surface_type' => ['required', 'string', 'max:80'],
            'dimensions' => ['nullable', 'string', 'max:60'],
            'hourly_price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'status' => ['nullable', 'string', Rule::in(['active', 'maintenance', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'hourly_price.min' => 'Harga per jam tidak boleh negatif.',
            'sport_category_id.required' => 'Kategori olahraga wajib dipilih.',
        ];
    }
}
