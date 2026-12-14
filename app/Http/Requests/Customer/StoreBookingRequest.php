<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'booking_type' => ['required', 'in:court_hourly,gym_package'],
            'venue_id' => ['required', 'integer', 'exists:venues,id'],
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'court_id' => ['required_if:booking_type,court_hourly', 'nullable', 'integer'],
            'start_time' => ['required_if:booking_type,court_hourly', 'nullable', 'date_format:H:i'],
            'end_time' => ['required_if:booking_type,court_hourly', 'nullable', 'date_format:H:i'],
            'gym_package_id' => ['required_if:booking_type,gym_package', 'nullable', 'integer'],
        ];
    }
}
