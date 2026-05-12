<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ProfileUpdateRequest;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    public function update(ProfileUpdateRequest $request): UserResource
    {
        $user = $request->user();
        $data = $request->validated();

        if (isset($data['name'])) {
            $user->name = $data['name'];
        }
        if (array_key_exists('phone_number', $data)) {
            $user->phone_number = $data['phone_number'];
        }
        $user->save();

        if ($user->patient) {
            $patient = $user->patient;
            foreach (['birthdate', 'gender', 'address', 'emergency_contact'] as $field) {
                if (array_key_exists($field, $data)) {
                    $patient->{$field} = $data[$field];
                }
            }
            $patient->syncSeniorFromBirthdate();
            $patient->save();
        }

        return new UserResource($user->fresh()->load('patient'));
    }

    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->password = $request->validated('password');
        $user->save();

        return response()->json(['message' => 'Password updated']);
    }
}
