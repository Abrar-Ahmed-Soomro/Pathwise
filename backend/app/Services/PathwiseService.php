<?php

namespace App\Services;

use App\Models\Pathwise;
use App\Models\Skill;
use App\Models\User;

class PathwiseService
{
    private AiAgentService $aiAgent;

    public function __construct(AiAgentService $aiAgent)
    {
        $this->aiAgent = $aiAgent;
    }

    public function generate(array $jobInput, ?User $user = null): array
    {
        $aiSkills = $this->aiAgent->extractSkills(
            $jobInput['title'],
            $jobInput['description']
        );

        $userId = $user?->id;
        $datasetScores = $this->computeDatasetScores($userId);
        $merged = $this->mergeWithDataset($aiSkills, $datasetScores);
        $ordered = $this->orderPathwise($merged);

        $pathwiseData = [
            'user_input' => $jobInput,
            'generated_plan' => $ordered,
        ];

        if ($user) {
            $pathwiseData['user_id'] = $user->id;
        }

        Pathwise::create($pathwiseData);

        return $ordered;
    }

    public function computeDatasetScores(?int $userId = null): array
    {
        $totalJobs = $userId
            ? Pathwise::where('user_id', $userId)->count()
            : Pathwise::count();
        $skills = Skill::with('classification')->get();
        $scores = [];

        foreach ($skills as $skill) {
            $frequency = $userId
                ? Pathwise::where('user_id', $userId)
                    ->whereJsonContains('generated_plan->skills', [['name' => $skill->name]])
                    ->count()
                : Pathwise::whereJsonContains('generated_plan->skills', [['name' => $skill->name]])
                    ->count();
            $demand = $this->classifyDemand($frequency, $totalJobs);

            $scores[$skill->name] = [
                'skill_id' => $skill->id,
                'name' => $skill->name,
                'description' => $skill->description,
                'classification' => $skill->classification->name,
                'frequency' => $frequency,
                'total_jobs' => $totalJobs,
                'demand' => $demand,
            ];
        }

        return $scores;
    }

    private function classifyDemand(int $frequency, int $totalJobs): string
    {
        if ($totalJobs === 0) {
            return 'rare';
        }

        $ratio = $frequency / $totalJobs;

        if ($ratio >= 1.0) {
            return 'common';
        }

        if ($ratio >= 0.6) {
            return 'mostly_required';
        }

        return 'rare';
    }

    private function mergeWithDataset(array $aiSkills, array $datasetScores): array
    {
        $merged = [];

        foreach ($aiSkills as $aiSkill) {
            $name = $aiSkill['name'];
            $dataset = $datasetScores[$name] ?? null;

            $merged[$name] = [
                'name' => $name,
                'description' => $aiSkill['description'] ?? ($dataset['description'] ?? ''),
                'classification' => $aiSkill['classification'] ?? ($dataset['classification'] ?? 'Soft Skills'),
                'frequency' => $dataset['frequency'] ?? 0,
                'total_jobs' => $dataset['total_jobs'] ?? Pathwise::count(),
                'demand' => $dataset['demand'] ?? 'rare',
                'source' => $dataset ? 'dataset+ai' : 'ai_only',
            ];
        }

        foreach ($datasetScores as $name => $score) {
            if (! isset($merged[$name])) {
                $merged[$name] = [
                    'name' => $name,
                    'description' => $score['description'],
                    'classification' => $score['classification'],
                    'frequency' => $score['frequency'],
                    'total_jobs' => $score['total_jobs'],
                    'demand' => $score['demand'],
                    'source' => 'dataset_only',
                ];
            }
        }

        return $merged;
    }

    private function orderPathwise(array $skills): array
    {
        $demandOrder = ['common' => 0, 'mostly_required' => 1, 'rare' => 2];

        usort($skills, function ($a, $b) use ($demandOrder) {
            $demandA = $demandOrder[$a['demand']] ?? 3;
            $demandB = $demandOrder[$b['demand']] ?? 3;

            if ($demandA !== $demandB) {
                return $demandA <=> $demandB;
            }

            if ($a['classification'] !== $b['classification']) {
                return $a['classification'] <=> $b['classification'];
            }

            return $b['frequency'] <=> $a['frequency'];
        });

        $grouped = [];

        foreach ($skills as $skill) {
            $grouped[$skill['demand']][$skill['classification']][] = $skill;
        }

        return [
            'skills' => $skills,
            'grouped' => $grouped,
            'summary' => $this->buildSummary($skills),
        ];
    }

    public function refreshSkillStats(array $plan, ?int $userId = null): array
    {
        $totalJobs = $userId
            ? Pathwise::where('user_id', $userId)->count()
            : Pathwise::count();

        if (! isset($plan['skills'])) {
            return $plan;
        }

        foreach ($plan['skills'] as &$skill) {
            $skillName = $skill['name'];
            $skill['frequency'] = $userId
                ? Pathwise::where('user_id', $userId)
                    ->whereJsonContains('generated_plan->skills', [['name' => $skillName]])
                    ->count()
                : Pathwise::whereJsonContains('generated_plan->skills', [['name' => $skillName]])
                    ->count();
            $skill['total_jobs'] = $totalJobs;
            $skill['demand'] = $this->classifyDemand($skill['frequency'], $totalJobs);
        }
        unset($skill);

        $plan['grouped'] = [];

        foreach ($plan['skills'] as $skill) {
            $plan['grouped'][$skill['demand']][$skill['classification']][] = $skill;
        }

        $plan['summary'] = $this->buildSummary($plan['skills']);

        return $plan;
    }

    private function buildSummary(array $skills): array
    {
        $counts = ['common' => 0, 'mostly_required' => 0, 'rare' => 0];

        foreach ($skills as $skill) {
            $counts[$skill['demand']]++;
        }

        return $counts;
    }
}
