<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourtBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        $venue = $this->route('venue');

        return $venue && $this->user()?->can('update', $venue);
    }

    public function rules(): array
    {
        return [
            'court_id' => ['nullable', 'integer', 'exists:courts,id'],
            'block_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i', 'required_with:end_time'],
            'end_time' => ['nullable', 'date_format:H:i', 'required_with:start_time', 'after:start_time'],
            'reason' => ['required', 'string', 'min:3', 'max:191'],
        ];
    }

    public function messages(): array
    {
        return [
            'end_time.after' => 'Jam selesai blokir harus lebih besar daripada jam mulai.',
            'reason.required' => 'Alasan blokir jadwal wajib diisi.',
        ];
    }
}
