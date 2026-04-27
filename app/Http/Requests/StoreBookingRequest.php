<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_in_time' => ['required', 'date_format:H:i'],
            'night_count' => ['required', 'integer', 'min:1', 'max:30'],
            'payment_method' => ['required', 'in:ewallet_ovo,ewallet_gopay,ewallet_dana,bank_bca,bank_mandiri,bank_bni,bank_bri'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ];
    }
}
