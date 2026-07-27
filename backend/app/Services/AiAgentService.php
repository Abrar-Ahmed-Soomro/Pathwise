<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class AiAgentService
{
    /**
     * Curated tech database: canonical name → [classification, ...search_patterns].
     * Patterns use \b word boundaries. Order matters: longer patterns first.
     */
    private const TECH_DB = [
        // Frontend
        'JavaScript' => ['Frontend', '/\bjavascript\b/i', '/\b(?:es6|es2015|ecmascript)\b/i'],
        'TypeScript' => ['Frontend', '/\btypescript\b/i', '/\bts\b/'],
        'React' => ['Frontend', '/\breact\b/i', '/\breact\.?js\b/i'],
        'Redux' => ['Frontend', '/\bredux\b/i'],
        'Vue' => ['Frontend', '/\bvue\b/i', '/\bvue\.?js\b/i'],
        'Vue.js' => ['Frontend', '/\bvue\.?js\b/i'],
        'Angular' => ['Frontend', '/\bangular\b/i', '/\bangular\.?js\b/i'],
        'Svelte' => ['Frontend', '/\bsvelte\b/i'],
        'Next.js' => ['Frontend', '/\bnext\.?js\b/i'],
        'Nuxt.js' => ['Frontend', '/\bnuxt\.?js\b/i'],
        'HTML' => ['Frontend', '/\bhtml\b/i'],
        'CSS' => ['Frontend', '/\bcss\b/i'],
        'Sass' => ['Frontend', '/\bsass\b/i', '/\bscss\b/i'],
        'Tailwind CSS' => ['Frontend', '/\btailwind\b/i'],
        'Bootstrap' => ['Frontend', '/\bbootstrap\b/i'],
        'Material UI' => ['Frontend', '/\bmaterial\s*ui\b/i', '/\bmui\b/i'],
        'Storybook' => ['Frontend', '/\bstorybook\b/i'],
        'Webpack' => ['Frontend', '/\bwebpack\b/i'],
        'Vite' => ['Frontend', '/\bvite\b/i'],
        'Esbuild' => ['Frontend', '/\besbuild\b/i'],
        'ESLint' => ['Frontend', '/\beslint\b/i'],
        'Micro Frontends' => ['Frontend', '/\bmicro[\s-]?front(?:end)?s?\b/i'],
        'React Testing Library' => ['Data', '/\breact\s*testing\s*library\b/i'],

        // Backend
        'PHP' => ['Backend', '/\bphp\b/i'],
        'Python' => ['Backend', '/\bpython\b/i'],
        'Java' => ['Backend', '/\bjava\b/i', '/\bjava\s*[\d.]+\b/i'],
        'Go' => ['Backend', '/\bgo\b[\s,;)]/i', '/\bgolang\b/i'],
        'Rust' => ['Backend', '/\brust\b/i'],
        'C#' => ['Backend', '/\bc#\b/i', '/\bc\s*sharp\b/i'],
        'C++' => ['Backend', '/\bc\+\+\b/i'],
        'Ruby' => ['Backend', '/\bruby\b/i'],
        'Swift' => ['Backend', '/\bswift\b/i'],
        'Kotlin' => ['Backend', '/\bkotlin\b/i'],
        'Laravel' => ['Backend', '/\blaravel\b/i'],
        'Django' => ['Backend', '/\bdjango\b/i'],
        'Flask' => ['Backend', '/\bflask\b/i'],
        'FastAPI' => ['Backend', '/\bfast\s*api\b/i'],
        'Spring Boot' => ['Backend', '/\bspring\s*boot\b/i'],
        'Node.js' => ['Backend', '/\bnode\.?js\b/i'],
        'Express.js' => ['Backend', '/\bexpress\.?js\b/i'],
        'ASP.NET' => ['Backend', '/\basp\.?net\b/i'],
        'Ruby on Rails' => ['Backend', '/\bruby\s*on\s*rails\b/i', '/\brails\b/i'],
        'REST APIs' => ['Backend', '/\brest\s*api/i', '/\brestful\b/i'],
        'GraphQL' => ['Backend', '/\bgraphql\b/i'],
        'gRPC' => ['Backend', '/\bgrpc\b/i'],
        'Doctrine' => ['Backend', '/\bdoctrine\b/i'],
        'Microservices' => ['Backend', '/\bmicroservice/i'],

        // Data
        'SQL' => ['Data', '/\bsql\b/i'],
        'PostgreSQL' => ['Data', '/\bpostgresql\b/i', '/\bpostgres\b/i'],
        'MySQL' => ['Data', '/\bmysql\b/i'],
        'MariaDB' => ['Data', '/\bmariadb\b/i'],
        'MongoDB' => ['Data', '/\bmongodb\b/i', '/\bmongo\b/i'],
        'Redis' => ['Data', '/\bredis\b/i'],
        'Elasticsearch' => ['Data', '/\belasticsearch\b/i', '/\belastic\s*search\b/i'],
        'DynamoDB' => ['Data', '/\bdynamo\s*db\b/i'],
        'Databricks' => ['Data', '/\bdatabricks\b/i'],
        'Apache Spark' => ['Data', '/\bspark\b/i', '/\bapache\s*spark\b/i'],
        'Delta Lake' => ['Data', '/\bdelta\s*lake\b/i'],
        'Kafka' => ['Data', '/\bkafka\b/i'],
        'RabbitMQ' => ['Data', '/\brabbitmq\b/i'],
        'TensorFlow' => ['Data', '/\btensorflow\b/i'],
        'PyTorch' => ['Data', '/\bpytorch\b/i'],
        'Scikit-learn' => ['Data', '/\bscikit[\s-]?learn\b/i', '/\bsklearn\b/i'],
        'PHPUnit' => ['Data', '/\bphpunit\b/i'],
        'Jest' => ['Data', '/\bjest\b/i'],
        'Selenium' => ['Data', '/\bselenium\b/i'],
        'Cypress' => ['Data', '/\bcypress\b/i'],
        'Playwright' => ['Data', '/\bplaywright\b/i'],

        // DevOps
        'Docker' => ['DevOps', '/\bdocker\b/i'],
        'Kubernetes' => ['DevOps', '/\bkubernetes\b/i', '/\bk8s\b/i'],
        'AWS' => ['DevOps', '/\baws\b/i', '/\bamazon\s*web\s*services\b/i'],
        'AWS Lambda' => ['DevOps', '/\baws\s*lambda\b/i', '/\blambda\b/i'],
        'AWS S3' => ['DevOps', '/\baws\s*s3\b/i', '/\bs3\b/'],
        'AWS SQS' => ['DevOps', '/\baws\s*sqs\b/i', '/\bsqs\b/'],
        'AWS SNS' => ['DevOps', '/\baws\s*sns\b/i', '/\bsns\b/'],
        'AWS ECS' => ['DevOps', '/\baws\s*ecs\b/i', '/\becs\b/'],
        'AWS Fargate' => ['DevOps', '/\bfargate\b/i'],
        'AWS Step Functions' => ['DevOps', '/\bstep\s*functions?\b/i'],
        'AWS Kinesis' => ['DevOps', '/\bkinesis\b/i'],
        'AWS API Gateway' => ['DevOps', '/\bapi\s*gateway\b/i'],
        'AWS RDS' => ['DevOps', '/\brds\b/', '/\baurora\b/i'],
        'GCP' => ['DevOps', '/\bgcp\b/i', '/\bgoogle\s*cloud\b/i'],
        'Azure' => ['DevOps', '/\bazure\b/i'],
        'CI/CD' => ['DevOps', '/\bci\s*\/?\s*cd\b/i', '/\bcontinuous\s*(integration|delivery|deployment)\b/i'],
        'Jenkins' => ['DevOps', '/\bjenkins\b/i'],
        'GitHub Actions' => ['DevOps', '/\bgithub\s*actions?\b/i'],
        'GitLab CI/CD' => ['DevOps', '/\bgitlab\s*ci\b/i'],
        'Git' => ['DevOps', '/\bgit\b/'],
        'GitHub' => ['DevOps', '/\bgithub\b/i'],
        'GitLab' => ['DevOps', '/\bgitlab\b/i'],
        'Bitbucket' => ['DevOps', '/\bbitbucket\b/i'],
        'Linux' => ['DevOps', '/\blinux\b/i'],
        'Nginx' => ['DevOps', '/\bnginx\b/i'],
        'Terraform' => ['DevOps', '/\bterraform\b/i'],
        'Ansible' => ['DevOps', '/\bansible\b/i'],
        'npm' => ['DevOps', '/\bnpm\b/'],
        'Composer' => ['DevOps', '/\bcomposer\b/i'],

        // Soft Skills
        'Communication' => ['Soft Skills', '/\bcommunication\b/i'],
        'Leadership' => ['Soft Skills', '/\bleadership\b/i', '/\blead(?:ing)?\s+a\s+team\b/i'],
        'Problem Solving' => ['Soft Skills', '/\bproblem[\s-]?solving\b/i'],
        'Collaboration' => ['Soft Skills', '/\bcollaboration\b/i', '/\bcollaborate\b/i'],
        'Mentoring' => ['Soft Skills', '/\bmentor(?:ing)?\b/i'],
        'Technical Writing' => ['Soft Skills', '/\btechnical\s*writing\b/i', '/\bdocumentation\b/i'],
        'Agile' => ['Soft Skills', '/\bagile\b/i'],
        'Scrum' => ['Soft Skills', '/\bscrum\b/i'],
        'Code Review' => ['Soft Skills', '/\bcode\s*review/i'],
    ];

    /**
     * Alias map for normalization.
     */
    private const ALIAS_MAP = [
        'react.js' => 'React',
        'reactjs' => 'React',
        'node' => 'Node.js',
        'nodejs' => 'Node.js',
        'express' => 'Express.js',
        'vue.js' => 'Vue',
        'vuejs' => 'Vue',
        'angular.js' => 'Angular',
        'next js' => 'Next.js',
        'nextjs' => 'Next.js',
        'tailwind css' => 'Tailwind CSS',
        'postgres' => 'PostgreSQL',
        'psql' => 'PostgreSQL',
        'mongo' => 'MongoDB',
        'elastic search' => 'Elasticsearch',
        'elastic' => 'Elasticsearch',
        'amazon web services' => 'AWS',
        'google cloud' => 'GCP',
        'microsoft azure' => 'Azure',
        'restful' => 'REST APIs',
        'restful api' => 'REST APIs',
        'rest api' => 'REST APIs',
        'github actions' => 'GitHub Actions',
        'cicd' => 'CI/CD',
        'ci/cd' => 'CI/CD',
        'graphql api' => 'GraphQL',
        'spring' => 'Spring Boot',
        'ruby on rails' => 'Ruby on Rails',
        'rails' => 'Ruby on Rails',
        'asp net' => 'ASP.NET',
        'c sharp' => 'C#',
        'golang' => 'Go',
        'docker' => 'Docker',
        'kubernetes' => 'Kubernetes',
        'k8s' => 'Kubernetes',
        'terraform' => 'Terraform',
        'ansible' => 'Ansible',
        'jenkins' => 'Jenkins',
        'redis' => 'Redis',
        'kafka' => 'Kafka',
        'dynamo db' => 'DynamoDB',
        'databricks' => 'Databricks',
        'spark' => 'Apache Spark',
        'aws lambda' => 'AWS Lambda',
        'lambda' => 'AWS Lambda',
        'aws s3' => 'AWS S3',
        's3' => 'AWS S3',
        'fargate' => 'AWS Fargate',
        'step functions' => 'AWS Step Functions',
        'api gateway' => 'AWS API Gateway',
        'serverless' => 'Serverless Framework',
        'redux' => 'Redux',
        'sentry' => 'Sentry',
        'jira' => 'Jira',
        'vscode' => 'VS Code',
        'visual studio code' => 'VS Code',
        'owasp' => 'OWASP',
        'agile' => 'Agile',
        'scrum' => 'Scrum',
        'microservices' => 'Microservices',
        'micro frontend' => 'Micro Frontends',
        'jest' => 'Jest',
        'playwright' => 'Playwright',
        'cypress' => 'Cypress',
        'selenium' => 'Selenium',
        'git' => 'Git',
        'github' => 'GitHub',
        'gitlab' => 'GitLab',
        'bitbucket' => 'Bitbucket',
        'storybook' => 'Storybook',
        'webpack' => 'Webpack',
        'vite' => 'Vite',
        'esbuild' => 'Esbuild',
        'eslint' => 'ESLint',
        'doctrine' => 'Doctrine',
        'phpunit' => 'PHPUnit',
        'npm' => 'npm',
        'composer' => 'Composer',
    ];

    public function extractSkills(string $title, string $description): array
    {
        // Step 1: Extract from text using curated tech database (always works, no API needed)
        $extracted = $this->extractFromText($description);

        // Step 2: Enhance with AI (if available) — merge AI results, keeping only verified ones
        $aiSkills = $this->extractViaAI($title, $description);

        // Step 3: Merge — text extraction is primary, AI adds anything missed
        $merged = $this->mergeResults($extracted, $aiSkills, $description);

        return $merged;
    }

    /**
     * Extract skills directly from job text using regex word-boundary matching.
     */
    private function extractFromText(string $description): array
    {
        $found = [];

        foreach (self::TECH_DB as $name => $config) {
            $classification = $config[0];
            $patterns = array_slice($config, 1);

            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $description)) {
                    $found[$name] = [
                        'name' => $name,
                        'classification' => $classification,
                        'description' => '',
                    ];
                    break;
                }
            }
        }

        return array_values($found);
    }

    /**
     * Extract via AI and filter out hallucinations.
     */
    private function extractViaAI(string $title, string $description): array
    {
        try {
            $response = OpenAI::chat()->create([
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user', 'content' => $this->buildPrompt($title, $description)],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.1,
            ]);

            $content = $response->choices[0]->message->content;
            $decoded = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON from AI');
            }

            $skills = $this->parseResponse($decoded);

            // Verify AI skills against text — only keep verified ones
            return $this->verifySkills($skills, $description);
        } catch (\Exception $e) {
            Log::error('AI extraction failed, using text extraction only', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Merge text-extracted and AI-extracted skills.
     * Text extraction is primary. AI fills gaps.
     */
    private function mergeResults(array $textSkills, array $aiSkills, string $description): array
    {
        $merged = [];
        $seen = [];

        // Add text-extracted skills first (high confidence)
        foreach ($textSkills as $skill) {
            $key = strtolower($skill['name']);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            // Generate description if empty
            if (empty($skill['description'])) {
                $skill['description'] = $this->generateDescription($skill['name'], $description);
            }

            $merged[] = $skill;
        }

        // Add AI-extracted skills that weren't already found
        foreach ($aiSkills as $skill) {
            $key = strtolower($skill['name']);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $merged[] = $skill;
        }

        return $merged;
    }

    /**
     * Verify skills against text using regex word-boundary matching.
     */
    private function verifySkills(array $skills, string $description): array
    {
        return array_filter($skills, function (array $skill) use ($description) {
            $name = $skill['name'];
            $techConfig = self::TECH_DB[$name] ?? null;

            if ($techConfig === null) {
                // Unknown to our DB — keep it (AI found something we don't track)
                return true;
            }

            $patterns = array_slice($techConfig, 1);
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $description)) {
                    return true;
                }
            }

            Log::info('Removed unverified AI skill', ['skill' => $name]);

            return false;
        });
    }

    /**
     * Generate a skill description based on the job context.
     */
    private function generateDescription(string $skillName, string $description): string
    {
        $lower = strtolower($description);

        if (str_contains($lower, 'tech stack') || str_contains($lower, 'technical stack')) {
            return "Listed in the technical stack";
        }

        return "Required for this role";
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are a skill extraction engine. Given a job posting, extract ONLY the skills, technologies, and tools that are EXPLICITLY mentioned in the text.

## CRITICAL RULES

1. **NO HALLUCINATION** — Extract ONLY what is literally written in the posting.
2. **NO DUPLICATES** — Each skill appears ONCE.
3. **EXTRACT FROM TECH STACK SECTIONS** — Extract EVERY item listed.
4. **DO NOT EXTRACT** — Generic filler, benefits, company info, education, vague terms.

## CLASSIFICATIONS
- Frontend: UI frameworks, CSS, HTML, bundlers, state management
- Backend: Server languages, frameworks, APIs, runtimes
- DevOps: CI/CD, containers, cloud, IaC, version control
- Data: Databases, data processing, search, testing frameworks
- Soft Skills: Communication, leadership, mentoring, methodologies

## OUTPUT FORMAT
{"skills":[{"name":"Canonical Name","classification":"Category","description":"Why needed"}]}
PROMPT;
    }

    private function buildPrompt(string $title, string $description): string
    {
        return <<<PROMPT
Extract skills from this job posting. ONLY include technologies explicitly mentioned.

TITLE: {$title}

DESCRIPTION:
{$description}

Look for a "Technical Stack" section — extract every item. Do NOT add unmentioned technologies.

Return JSON now.
PROMPT;
    }

    private function parseResponse(array $decoded): array
    {
        $skills = $decoded['skills'] ?? [];
        $validClassifications = ['Frontend', 'Backend', 'DevOps', 'Data', 'Soft Skills'];
        $seen = [];
        $result = [];

        foreach ($skills as $skill) {
            $classification = $skill['classification'] ?? 'Soft Skills';
            if (! in_array($classification, $validClassifications)) {
                $classification = 'Soft Skills';
            }

            $name = trim($skill['name'] ?? 'Unknown');

            $lowerName = strtolower($name);
            if (isset(self::ALIAS_MAP[$lowerName])) {
                $name = self::ALIAS_MAP[$lowerName];
            }

            $key = strtolower($name);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $result[] = [
                'name' => $name,
                'classification' => $classification,
                'description' => trim($skill['description'] ?? ''),
            ];
        }

        return $result;
    }

    /**
     * Fallback: text extraction only (no AI).
     */
    private function fallbackResponse(string $title, string $description): array
    {
        $skills = $this->extractFromText($description);

        foreach ($skills as &$skill) {
            if (empty($skill['description'])) {
                $skill['description'] = "Required for {$title}";
            }
        }

        if (empty($skills)) {
            $skills[] = [
                'name' => 'Communication',
                'classification' => 'Soft Skills',
                'description' => 'Essential soft skill for any role',
            ];
        }

        return $skills;
    }
}
