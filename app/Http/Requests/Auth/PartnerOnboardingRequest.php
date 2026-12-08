<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PartnerOnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $districts = config('sportspace.banyuwangi_districts', []);
        $bounds = config('sportspace.banyuwangi_bounds');

        return [
            // Step 1: Partner Account
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],

            // Step 2: Initial Venue (Banyuwangi only)
            'venue_name' => ['required', 'string', 'max:150'],
            'sport_categories' => ['required', 'array', 'min:1'],
            'sport_categories.*' => ['required', 'integer', 'exists:sport_categories,id'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'facilities' => ['nullable'],
            'starting_price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'district' => ['required', 'string', Rule::in($districts)],
            'latitude' => [
                'nullable',
                'numeric',
                'required_with:longitude',
                'between:' . $bounds['lat_min'] . ',' . $bounds['lat_max'],
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'required_with:latitude',
                'between:' . $bounds['lng_min'] . ',' . $bounds['lng_max'],
            ],

            // Step 3: Venue Photos (1..8, jpg/jpeg/png/webp, max 2MB)
            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'district.in' => 'Wilayah venue harus berada di kecamatan resmi Kabupaten Banyuwangi.',
            'latitude.between' => 'Koordinat latitude berada di luar wilayah Kabupaten Banyuwangi.',
            'longitude.between' => 'Koordinat longitude berada di luar wilayah Kabupaten Banyuwangi.',
            'images.required' => 'Unggah minimal 1 foto venue.',
            'images.min' => 'Unggah minimal 1 foto venue.',
            'images.max' => 'Maksimal 8 foto venue yang dapat diunggah sekaligus.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ];
    }
}
