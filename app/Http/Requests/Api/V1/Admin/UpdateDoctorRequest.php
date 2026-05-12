<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $doctorId = $this->route('doctor')?->id ?? $this->route('doctor');

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'specialization' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:doctors,email,'.$doctorId],
            'phone_number' => ['nullable', 'string', 'max:32'],
            'availability_status' => ['nullable', 'string', 'in:active,inactive'],
        ];
    }
}
