<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    public function index(): JsonResponse
    {
        $byStatus = Appointment::query()
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        $seniorPatients = Patient::query()->where('is_senior', true)->count();

        return response()->json([
            'appointments_total' => Appointment::query()->count(),
            'appointments_today' => Appointment::query()->whereDate('appointment_date', now()->toDateString())->count(),
            'patients_total' => Patient::query()->count(),
            'senior_patients' => $seniorPatients,
            'doctors_active' => Doctor::query()->where('availability_status', 'active')->count(),
            'appointments_by_status' => $byStatus,
        ]);
    }
}
