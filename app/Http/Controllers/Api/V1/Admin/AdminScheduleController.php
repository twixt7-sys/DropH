<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\StoreScheduleRequest;
use App\Http\Resources\DoctorScheduleResource;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\JsonResponse;

class AdminScheduleController extends Controller
{
    public function store(StoreScheduleRequest $request, Doctor $doctor): JsonResponse
    {
        $data = $request->validated();

        $schedule = DoctorSchedule::query()->create([
            'doctor_id' => $doctor->id,
            'available_date' => $data['available_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'max_patients' => $data['max_patients'] ?? 8,
        ]);

        return (new DoctorScheduleResource($schedule))->response()->setStatusCode(201);
    }
}
