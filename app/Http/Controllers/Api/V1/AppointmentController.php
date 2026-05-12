<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\BookAppointmentRequest;
use App\Http\Requests\Api\V1\RescheduleAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Repositories\AppointmentRepository;
use App\Services\AppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentRepository $repository,
        protected AppointmentService $appointmentService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection|JsonResponse
    {
        $user = $request->user();
        if ($user->role !== UserRole::Patient->value || ! $user->patient) {
            return response()->json(['data' => []]);
        }

        $appointments = $this->repository->forPatient($user->patient->id)->paginate(20);

        return AppointmentResource::collection($appointments);
    }

    public function store(BookAppointmentRequest $request): JsonResponse|AppointmentResource
    {
        $user = $request->user();
        if ($user->role !== UserRole::Patient->value || ! $user->patient) {
            abort(403);
        }

        try {
            $appointment = $this->appointmentService->book(
                $user->patient,
                (int) $request->validated('doctor_id'),
                (int) $request->validated('schedule_id'),
                $request->validated('notes')
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return (new AppointmentResource($appointment))->response()->setStatusCode(201);
    }

    public function reschedule(RescheduleAppointmentRequest $request, Appointment $appointment): JsonResponse|AppointmentResource
    {
        $this->authorize('manageAsPatient', $appointment);

        try {
            $updated = $this->appointmentService->reschedule(
                $appointment,
                (int) $request->validated('schedule_id')
            );
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return new AppointmentResource($updated);
    }

    public function destroy(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorize('manageAsPatient', $appointment);

        if ($appointment->status === 'cancelled') {
            return response()->json(['message' => 'Already cancelled'], 422);
        }

        $this->appointmentService->cancel($appointment);

        return response()->json(['message' => 'Appointment cancelled']);
    }
}
