<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Doctor\StoreDoctorScheduleRequest;
use App\Http\Requests\Api\V1\Doctor\UpdateDoctorScheduleRequest;
use App\Http\Resources\DoctorScheduleResource;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Repositories\AppointmentRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DoctorScheduleController extends Controller
{
    public function __construct(
        protected AppointmentRepository $appointments,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $doctor = $this->resolveDoctor($request);

        $list = DoctorSchedule::query()
            ->where('doctor_id', $doctor->id)
            ->where('available_date', '>=', now()->toDateString())
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->paginate(40)
            ->through(function (DoctorSchedule $schedule) {
                $schedule->booked_count = $this->appointments->countBookedForSchedule($schedule->id);

                return $schedule;
            });

        return DoctorScheduleResource::collection($list);
    }

    public function store(StoreDoctorScheduleRequest $request): JsonResponse
    {
        $doctor = $this->resolveDoctor($request);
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

    public function update(UpdateDoctorScheduleRequest $request, DoctorSchedule $schedule): DoctorScheduleResource
    {
        $doctor = $this->resolveDoctor($request);
        abort_unless((int) $schedule->doctor_id === (int) $doctor->id, 403);

        $schedule->fill($request->validated());
        $schedule->save();

        return new DoctorScheduleResource($schedule->fresh());
    }

    public function destroy(Request $request, DoctorSchedule $schedule): JsonResponse
    {
        $doctor = $this->resolveDoctor($request);
        abort_unless((int) $schedule->doctor_id === (int) $doctor->id, 403);

        $schedule->delete();

        return response()->json(['message' => 'Schedule removed']);
    }

    private function resolveDoctor(Request $request): Doctor
    {
        $doctor = $request->user()->doctorProfile;
        abort_if(! $doctor, 403, 'No doctor profile linked to this account.');

        return $doctor;
    }
}
