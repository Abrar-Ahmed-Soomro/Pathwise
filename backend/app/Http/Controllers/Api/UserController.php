<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        if ($request->has('skill_ids')) {
            $user->skills()->sync($request->skill_ids);
        }

        return response()->json(
            $user->load('skills.classification')
        );
    }
}
