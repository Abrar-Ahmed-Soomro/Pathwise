<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreJobRequest;
use App\Services\PathwiseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PathwiseController extends Controller
{
    public function __construct(
        private PathwiseService $pathwiseService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $pathwise = $request->user()
            ->pathwise()
            ->latest()
            ->get();

        return response()->json($pathwise);
    }

    public function generate(StoreJobRequest $request): JsonResponse
    {
        $plan = $this->pathwiseService->generate(
            $request->validated(),
            $request->user()
        );

        return response()->json([
            'pathwise' => $plan,
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $pathwise = $request->user()
            ->pathwise()
            ->findOrFail($id);

        return response()->json($pathwise);
    }
}
