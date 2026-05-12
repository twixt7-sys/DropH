<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin User */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'phone_number' => $this->phone_number,
            'patient' => $this->whenLoaded('patient', fn () => [
                'id' => $this->patient->id,
                'birthdate' => $this->patient->birthdate?->toDateString(),
                'gender' => $this->patient->gender,
                'address' => $this->patient->address,
                'is_senior' => $this->patient->is_senior,
                'emergency_contact' => $this->patient->emergency_contact,
            ]),
        ];
    }
}
