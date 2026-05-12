<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\DoctorScheduleResource;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Repositories\AppointmentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DoctorDirectoryController extends Controller
{
    public function __construct(
        protected AppointmentRepository $appointments,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $doctors = Doctor::query()
            ->where('availability_status', 'active')
            ->orderBy('name')
            ->paginate(30);

        return DoctorResource::collection($doctors);
    }

    public function schedules(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'doctor_id' => ['nullable', 'integer', 'exists:doctors,id'],
            'from' => ['nullable', 'date'],
        ]);

        $q = DoctorSchedule::query()
            ->with('doctor')
            ->where('available_date', '>=', $request->input('from', now()->toDateString()))
            ->orderBy('available_date')
            ->orderBy('start_time');

        if ($request->filled('doctor_id')) {
            $q->where('doctor_id', $request->integer('doctor_id'));
        }

        $schedules = $q->paginate(50)->through(function (DoctorSchedule $schedule) {
            $schedule->booked_count = $this->appointments->countBookedForSchedule($schedule->id);

            return $schedule;
        });

        return DoctorScheduleResource::collection($schedules);
    }
}
