<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreJobRequest;
use App\Models\JobPosting;

class JobPostingController extends Controller
{
    public function index()
    {
        $jobs = JobPosting::with('skills.classification')->get();

        return response()->json($jobs);
    }

    public function store(StoreJobRequest $request)
    {
        $job = JobPosting::create($request->validated());

        return response()->json($job, 201);
    }
}
