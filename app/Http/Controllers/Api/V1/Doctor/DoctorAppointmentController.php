<?php

namespace App\Http\Controllers\Api\V1\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Doctor\UpdateAppointmentStatusRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Repositories\AppointmentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DoctorAppointmentController extends Controller
{
    public function __construct(
        protected AppointmentRepository $repository,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $doctor = $this->resolveDoctor($request);

        $list = $this->repository->forDoctor($doctor->id)->paginate(25);

        return AppointmentResource::collection($list);
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, Appointment $appointment): AppointmentResource
    {
        $doctor = $this->resolveDoctor($request);
        abort_unless((int) $appointment->doctor_id === (int) $doctor->id, 403);

        $appointment->status = $request->validated('status');
        $appointment->save();

        return new AppointmentResource($appointment->fresh(['patient.user', 'doctor', 'schedule']));
    }

    private function resolveDoctor(Request $request): Doctor
    {
        $doctor = $request->user()->doctorProfile;
        abort_if(! $doctor, 403, 'No doctor profile linked to this account.');

        return $doctor;
    }
}
