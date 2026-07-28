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
        $userId = $request->user()->id;

        $pathwise = $request->user()
            ->pathwise()
            ->latest()
            ->get()
            ->map(function ($plan) use ($userId) {
                $plan->generated_plan = $this->pathwiseService->refreshSkillStats(
                    $plan->generated_plan,
                    $userId
                );

                return $plan;
            });

        return response()->json($pathwise);
    }

    public function generate(StoreJobRequest $request): JsonResponse
    {
        $plan = $this->pathwiseService->generate(
            $request->validated(),
            $request->user()
        );

        $plan = $this->pathwiseService->refreshSkillStats($plan, $request->user()->id);

        return response()->json([
            'pathwise' => $plan,
        ]);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $pathwise = $request->user()
            ->pathwise()
            ->findOrFail($id);

        $pathwise->generated_plan = $this->pathwiseService->refreshSkillStats(
            $pathwise->generated_plan,
            $request->user()->id
        );

        return response()->json($pathwise);
    }

    public function destroy(Request $request, string $id): \Illuminate\Http\Response
    {
        $pathwise = $request->user()
            ->pathwise()
            ->findOrFail($id);

        $pathwise->delete();

        return response()->noContent();
    }
}
