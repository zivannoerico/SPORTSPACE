<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGymPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $venue = $this->route('venue');

        return $venue && $this->user()?->can('update', $venue);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'access_type' => ['required', 'string', Rule::in(['daily_pass', 'session_pack', 'membership'])],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'session_quota' => ['nullable', 'required_if:access_type,session_pack', 'integer', 'min:1', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'perks' => ['nullable'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min' => 'Harga paket tidak boleh negatif.',
            'session_quota.required_if' => 'Jumlah sesi wajib diisi untuk paket berbasis sesi.',
            'session_quota.min' => 'Jumlah sesi minimal 1.',
        ];
    }
}
