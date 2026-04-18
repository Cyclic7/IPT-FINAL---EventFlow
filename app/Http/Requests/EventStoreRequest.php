<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Event::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'max_capacity' => 'required|integer|min:1',
            'status' => ['required', Rule::in(['draft', 'published'])],
            'organizer_id' => 'nullable|exists:users,id',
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
            'start_date.after' => 'The start date must be a date after today.',
            'end_date.after' => 'The end date must be after the start date.',
            'status.in' => 'The status must be either draft or published.',
        ];
    }
}
