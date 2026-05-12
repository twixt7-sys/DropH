<?php

namespace App\Http\Resources;

use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin DoctorSchedule */
class DoctorScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'available_date' => $this->available_date?->toDateString(),
            'start_time' => (string) $this->start_time,
            'end_time' => (string) $this->end_time,
            'max_patients' => $this->max_patients,
            'booked_count' => $this->when(isset($this->booked_count), $this->booked_count),
        ];
    }
}
