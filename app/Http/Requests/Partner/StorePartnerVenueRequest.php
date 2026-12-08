<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePartnerVenueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPartner() && $this->user()?->partnerProfile?->status === 'approved';
    }

    public function rules(): array
    {
        $districts = config('sportspace.banyuwangi_districts', []);
        $bounds = config('sportspace.banyuwangi_bounds');

        return [
            'name' => ['required', 'string', 'max:150'],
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
            'images' => ['required', 'array', 'min:1', 'max:8'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'district.in' => 'Wilayah venue harus berada di Kabupaten Banyuwangi.',
            'latitude.between' => 'Koordinat berada di luar wilayah Kabupaten Banyuwangi.',
            'longitude.between' => 'Koordinat berada di luar wilayah Kabupaten Banyuwangi.',
            'images.required' => 'Unggah minimal 1 foto venue.',
            'images.max' => 'Maksimal 8 foto per venue.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'images.*.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
