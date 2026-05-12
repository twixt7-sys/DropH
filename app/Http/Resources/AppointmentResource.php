<?php

namespace App\Http\Resources;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Appointment */
class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appointment_date' => $this->appointment_date?->toDateString(),
            'status' => $this->status,
            'priority_level' => $this->priority_level,
            'notes' => $this->notes,
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'schedule' => new DoctorScheduleResource($this->whenLoaded('schedule')),
            'patient' => $this->when(
                $this->relationLoaded('patient') && $this->patient?->relationLoaded('user'),
                fn () => [
                    'id' => $this->patient->id,
                    'name' => $this->patient->user->name,
                    'email' => $this->patient->user->email,
                    'is_senior' => $this->patient->is_senior,
                ]
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
