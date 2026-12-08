<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnerVenueRequest extends FormRequest
{
    public function authorize(): bool
    {
        $venue = $this->route('venue');

        return $venue && $this->user()?->can('update', $venue);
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
            // Partner cannot self-approve; only toggle inactive/approved when already approved
            'status' => ['nullable', 'string', Rule::in(['approved', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'district.in' => 'Wilayah venue harus berada di Kabupaten Banyuwangi.',
            'latitude.between' => 'Koordinat berada di luar wilayah Kabupaten Banyuwangi.',
            'longitude.between' => 'Koordinat berada di luar wilayah Kabupaten Banyuwangi.',
        ];
    }
}
