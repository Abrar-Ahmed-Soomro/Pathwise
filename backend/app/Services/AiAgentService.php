<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class AiAgentService
{
    public function extractSkills(string $title, string $description, string $requirements): array
    {
        $prompt = $this->buildPrompt($title, $description, $requirements);

        try {
            $response = OpenAI::chat()->create([
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.3,
            ]);

            $content = $response->choices[0]->message->content;
            $decoded = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON from AI: '.$content);
            }

            return $this->parseResponse($decoded);
        } catch (\Exception $e) {
            Log::error('AI agent failed', [
                'error' => $e->getMessage(),
                'job_title' => $title,
            ]);

            return $this->fallbackResponse($title, $description, $requirements);
        }
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are a skill extraction agent. Given a job posting, extract the required skills
and classify each skill into one of these categories:
- Frontend
- Backend
- DevOps
- Data
- Soft Skills

Return a JSON object with this exact structure:
{
  "skills": [
    {
      "name": "Skill Name",
      "classification": "Category Name",
      "description": "Brief description of the skill"
    }
  ]
}

Rules:
- Extract 4-8 key skills from the job posting.
- Each skill must belong to exactly one classification.
- Use clear, standard skill names (e.g., "JavaScript", "Docker", "Communication").
- Keep descriptions concise (one sentence).
- Do NOT include generic skills like "teamwork" unless explicitly mentioned.
- Return ONLY valid JSON, no markdown or extra text.
PROMPT;
    }

    private function buildPrompt(string $title, string $description, string $requirements): string
    {
        return <<<PROMPT
Job Title: {$title}

Description: {$description}

Requirements: {$requirements}

Extract the required skills and classify them.
PROMPT;
    }

    private function parseResponse(array $decoded): array
    {
        $skills = $decoded['skills'] ?? [];

        return array_map(fn (array $skill) => [
            'name' => $skill['name'] ?? 'Unknown',
            'classification' => $skill['classification'] ?? 'Soft Skills',
            'description' => $skill['description'] ?? '',
        ], $skills);
    }

    private function fallbackResponse(string $title, string $description, string $requirements): array
    {
        $allText = strtolower("$title $description $requirements");

        $knownSkills = [
            'JavaScript' => 'Frontend',
            'TypeScript' => 'Frontend',
            'React' => 'Frontend',
            'Vue' => 'Frontend',
            'HTML' => 'Frontend',
            'CSS' => 'Frontend',
            'Tailwind' => 'Frontend',
            'PHP' => 'Backend',
            'Python' => 'Backend',
            'Laravel' => 'Backend',
            'Node.js' => 'Backend',
            'REST APIs' => 'Backend',
            'GraphQL' => 'Backend',
            'SQL' => 'Data',
            'PostgreSQL' => 'Data',
            'MySQL' => 'Data',
            'Redis' => 'Backend',
            'Docker' => 'DevOps',
            'Kubernetes' => 'DevOps',
            'AWS' => 'DevOps',
            'CI/CD' => 'DevOps',
            'Git' => 'DevOps',
            'Linux' => 'DevOps',
            'Communication' => 'Soft Skills',
            'Leadership' => 'Soft Skills',
            'Problem Solving' => 'Soft Skills',
        ];

        $found = [];

        foreach ($knownSkills as $skill => $classification) {
            if (str_contains($allText, strtolower($skill))) {
                $found[] = [
                    'name' => $skill,
                    'classification' => $classification,
                    'description' => "Required for {$title}",
                ];
            }
        }

        if (empty($found)) {
            $found[] = [
                'name' => 'Communication',
                'classification' => 'Soft Skills',
                'description' => 'Essential soft skill for any role',
            ];
        }

        return $found;
    }
}
