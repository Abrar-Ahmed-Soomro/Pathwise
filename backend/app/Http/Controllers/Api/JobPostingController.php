<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreJobRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $jobs = $request->user()
            ->jobPostings()
            ->with('skills.classification')
            ->get();

        return response()->json($jobs);
    }

    public function store(StoreJobRequest $request): JsonResponse
    {
        $job = $request->user()->jobPostings()->create($request->validated());

        if ($request->has('skill_ids')) {
            $job->skills()->attach($request->skill_ids);
        }

        return response()->json($job->load('skills.classification'), 201);
    }
}
