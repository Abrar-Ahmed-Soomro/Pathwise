<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreJobRequest;
use App\Models\Pathwise;
use App\Services\PathwiseService;

class PathwiseController extends Controller
{
    public function __construct(
        private PathwiseService $pathwiseService,
    ) {}

    public function index()
    {
        $pathwise = Pathwise::latest()->get();

        return response()->json($pathwise);
    }

    public function generate(StoreJobRequest $request)
    {
        $plan = $this->pathwiseService->generate($request->validated());

        return response()->json([
            'pathwise' => $plan,
        ]);
    }

    public function show(string $id)
    {
        $pathwise = Pathwise::findOrFail($id);

        return response()->json($pathwise);
    }
}
