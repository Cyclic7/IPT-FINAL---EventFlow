<?php

namespace App\Http\Requests;

use App\Models\Registration;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Registration::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'Please choose an event to register for.',
            'event_id.exists' => 'The selected event could not be found.',
        ];
    }
}
