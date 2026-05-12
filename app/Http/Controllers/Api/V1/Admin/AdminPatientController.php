<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminPatientController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $patients = Patient::query()
            ->with('user')
            ->orderByDesc('id')
            ->paginate(40)
            ->through(fn (Patient $p) => [
                'id' => $p->id,
                'name' => $p->user->name,
                'email' => $p->user->email,
                'phone_number' => $p->user->phone_number,
                'is_senior' => $p->is_senior,
                'birthdate' => $p->birthdate?->toDateString(),
            ]);

        return response()->json($patients);
    }
}
