<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class BookAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
