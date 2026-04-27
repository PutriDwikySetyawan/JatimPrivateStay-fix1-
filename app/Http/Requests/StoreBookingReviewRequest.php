<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingReviewRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $rating = $this->input('rating');
        $comment = $this->input('comment');

        $this->merge([
            'property_rating' => $this->input('property_rating', $rating),
            'property_comment' => $this->input('property_comment', $comment),
            'platform_rating' => $this->input('platform_rating', $rating),
            'platform_comment' => $this->input('platform_comment', $comment),
        ]);
    }

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'property_rating' => ['required', 'integer', 'between:1,5'],
            'property_comment' => ['nullable', 'string', 'max:3000'],
            'platform_rating' => ['required', 'integer', 'between:1,5'],
            'platform_comment' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
