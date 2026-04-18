<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $event = $this->route('event');

        return $event !== null && ($this->user()?->can('update', $event) ?? false);
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'location' => 'sometimes|string|max:255',
            'start_date' => 'sometimes|date|after:now',
            'end_date' => 'sometimes|date|after:start_date',
            'max_capacity' => [
                'sometimes',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    $event = $this->route('event');
                    if ($value < $event->confirmedRegistrationsCount()) {
                        $fail('The max capacity cannot be less than the current number of confirmed registrations (' . $event->confirmedRegistrationsCount() . ').');
                    }
                },
            ],
            'status' => ['sometimes', Rule::in(['draft', 'published', 'cancelled'])],
            'organizer_id' => 'sometimes|exists:users,id',
            'event_category_id' => 'nullable|exists:event_categories,id',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function attributes(): array
    {
        return [
            'event_category_id' => 'event category',
            'cover_image' => 'cover image',
            'max_capacity' => 'maximum capacity',
            'organizer_id' => 'organizer',
            'start_date' => 'start date',
            'end_date' => 'end date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'The event title must not exceed 255 characters.',
            'location.max' => 'The location must not exceed 255 characters.',
            'start_date.after' => 'The start date must be a date after today.',
            'end_date.after' => 'The end date must be after the start date.',
            'max_capacity.min' => 'The maximum capacity must be at least 1.',
            'status.in' => 'The status must be one of: draft, published, or cancelled.',
            'event_category_id.exists' => 'The selected event category is invalid.',
            'cover_image.image' => 'The cover image must be an image file.',
            'cover_image.mimes' => 'The cover image must be a file of type: jpg, jpeg, png, webp.',
            'cover_image.max' => 'The cover image must not be larger than 2MB.',
        ];
    }
}
