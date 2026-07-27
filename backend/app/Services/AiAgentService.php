<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class AiAgentService
{
    /**
     * Canonical name → search terms (all must be checked against job text).
     */
    private const SKILL_TERMS = [
        'JavaScript' => ['javascript', 'js'],
        'TypeScript' => ['typescript', 'ts'],
        'React' => ['react', 'react.js', 'reactjs'],
        'Redux' => ['redux'],
        'Vue' => ['vue', 'vue.js', 'vuejs'],
        'Angular' => ['angular', 'angular.js'],
        'Svelte' => ['svelte'],
        'Next.js' => ['next.js', 'nextjs', 'next js'],
        'Nuxt.js' => ['nuxt.js', 'nuxtjs', 'nuxt js'],
        'HTML' => ['html'],
        'CSS' => ['css'],
        'Sass' => ['sass', 'scss'],
        'Tailwind CSS' => ['tailwind', 'tailwind css'],
        'Bootstrap' => ['bootstrap'],
        'Material UI' => ['material ui', 'mui'],
        'PHP' => ['php'],
        'Python' => ['python'],
        'Java' => ['java'],
        'Go' => ['go ', 'golang'],
        'Rust' => ['rust'],
        'C#' => ['c#', 'c sharp'],
        'C++' => ['c++'],
        'Ruby' => ['ruby'],
        'Swift' => ['swift'],
        'Kotlin' => ['kotlin'],
        'Laravel' => ['laravel'],
        'Django' => ['django'],
        'Flask' => ['flask'],
        'FastAPI' => ['fastapi', 'fast api'],
        'Spring Boot' => ['spring boot', 'spring'],
        'Node.js' => ['node.js', 'nodejs', 'node js'],
        'Express.js' => ['express.js', 'expressjs', 'express js', 'express '],
        'ASP.NET' => ['asp.net', 'asp net'],
        'Ruby on Rails' => ['ruby on rails', 'rails'],
        'REST APIs' => ['rest api', 'rest apis', 'restful', 'rest '],
        'GraphQL' => ['graphql'],
        'gRPC' => ['grpc'],
        'Serverless Framework' => ['serverless'],
        'SQL' => ['sql'],
        'PostgreSQL' => ['postgresql', 'postgres', 'psql'],
        'MySQL' => ['mysql'],
        'MariaDB' => ['mariadb', 'maria db'],
        'MongoDB' => ['mongodb', 'mongo'],
        'Redis' => ['redis'],
        'Elasticsearch' => ['elasticsearch', 'elastic search', 'elastic'],
        'DynamoDB' => ['dynamodb', 'dynamo db', 'dynamo'],
        'Databricks' => ['databricks', 'data bricks'],
        'Apache Spark' => ['spark', 'apache spark'],
        'Delta Lake' => ['delta lake'],
        'Kafka' => ['kafka'],
        'RabbitMQ' => ['rabbitmq', 'rabbit mq'],
        'TensorFlow' => ['tensorflow', 'tensor flow'],
        'PyTorch' => ['pytorch', 'py torch'],
        'Scikit-learn' => ['scikit-learn', 'scikit learn', 'sklearn'],
        'Docker' => ['docker'],
        'Kubernetes' => ['kubernetes', 'k8s'],
        'AWS' => ['aws', 'amazon web services', 'amazon'],
        'AWS Lambda' => ['aws lambda', 'lambda'],
        'AWS S3' => ['aws s3', 's3'],
        'AWS SQS' => ['aws sqs', 'sqs'],
        'AWS SNS' => ['aws sns', 'sns'],
        'AWS ECS' => ['aws ecs', 'ecs'],
        'AWS Fargate' => ['fargate'],
        'AWS Step Functions' => ['step functions'],
        'AWS Kinesis' => ['kinesis'],
        'AWS API Gateway' => ['api gateway'],
        'AWS RDS' => ['rds', 'aurora'],
        'GCP' => ['gcp', 'google cloud'],
        'Azure' => ['azure', 'microsoft azure'],
        'CI/CD' => ['ci/cd', 'cicd', 'ci cd', 'continuous integration', 'continuous delivery', 'continuous deployment'],
        'Jenkins' => ['jenkins'],
        'GitHub Actions' => ['github actions'],
        'GitLab CI/CD' => ['gitlab ci', 'gitlab cd'],
        'Git' => ['git'],
        'GitHub' => ['github'],
        'GitLab' => ['gitlab'],
        'Bitbucket' => ['bitbucket'],
        'Linux' => ['linux'],
        'Nginx' => ['nginx'],
        'Apache' => ['apache'],
        'Terraform' => ['terraform'],
        'Ansible' => ['ansible'],
        'Jest' => ['jest'],
        'React Testing Library' => ['react testing library'],
        'Selenium' => ['selenium'],
        'Cypress' => ['cypress'],
        'Playwright' => ['playwright'],
        'Sentry' => ['sentry'],
        'Jira' => ['jira'],
        'VS Code' => ['vscode', 'vs code', 'visual studio code'],
        'Communication' => ['communication', 'communicate'],
        'Leadership' => ['leadership', 'lead a team', 'technical authority'],
        'Problem Solving' => ['problem solving', 'problem-solving'],
        'Collaboration' => ['collaboration', 'collaborate'],
        'Mentoring' => ['mentor', 'mentoring'],
        'Team Management' => ['team management'],
        'Technical Writing' => ['technical writing', 'documentation'],
        'Agile' => ['agile'],
        'Scrum' => ['scrum'],
        'Kanban' => ['kanban'],
        'Microservices' => ['microservice', 'micro service'],
        'Micro Frontends' => ['micro frontend', 'micro frontends'],
        'Code Review' => ['code review'],
        'Unit Testing' => ['unit testing', 'unit test'],
        'Integration Testing' => ['integration testing', 'integration test'],
        'API Testing' => ['api testing', 'api test'],
        'OWASP' => ['owasp'],
        'Event-Driven Architecture' => ['event-driven', 'event driven'],
        'Machine Learning' => ['machine learning', 'ml'],
        'Deep Learning' => ['deep learning'],
        'AI' => ['ai', 'artificial intelligence'],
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
        'nuxt js' => 'Nuxt.js',
        'nuxtjs' => 'Nuxt.js',
        'tailwind css' => 'Tailwind CSS',
        'postgres' => 'PostgreSQL',
        'psql' => 'PostgreSQL',
        'mongo' => 'MongoDB',
        'mongo db' => 'MongoDB',
        'elastic search' => 'Elasticsearch',
        'elastic' => 'Elasticsearch',
        'amazon web services' => 'AWS',
        'amazon' => 'AWS',
        'google cloud platform' => 'GCP',
        'google cloud' => 'GCP',
        'microsoft azure' => 'Azure',
        'rest' => 'REST APIs',
        'restful' => 'REST APIs',
        'restful api' => 'REST APIs',
        'restful apis' => 'REST APIs',
        'rest api' => 'REST APIs',
        'rest apis' => 'REST APIs',
        'github actions' => 'GitHub Actions',
        'gitlab ci' => 'GitLab CI/CD',
        'cicd' => 'CI/CD',
        'ci/cd' => 'CI/CD',
        'ci cd' => 'CI/CD',
        'graphql api' => 'GraphQL',
        'spring' => 'Spring Boot',
        'ruby on rails' => 'Ruby on Rails',
        'rails' => 'Ruby on Rails',
        'asp net' => 'ASP.NET',
        'dot net' => '.NET',
        '.net' => '.NET',
        'c sharp' => 'C#',
        'golang' => 'Go',
        'pytorch' => 'PyTorch',
        'tensorflow' => 'TensorFlow',
        'scikit learn' => 'Scikit-learn',
        'machine learning' => 'Machine Learning',
        'deep learning' => 'Deep Learning',
        'artificial intelligence' => 'AI',
        'react testing library' => 'React Testing Library',
        'jest' => 'Jest',
        'playwright' => 'Playwright',
        'cypress' => 'Cypress',
        'selenium' => 'Selenium',
        'docker' => 'Docker',
        'kubernetes' => 'Kubernetes',
        'k8s' => 'Kubernetes',
        'terraform' => 'Terraform',
        'ansible' => 'Ansible',
        'jenkins' => 'Jenkins',
        'nginx' => 'Nginx',
        'linux' => 'Linux',
        'redis' => 'Redis',
        'kafka' => 'Kafka',
        'rabbitmq' => 'RabbitMQ',
        'dynamo db' => 'DynamoDB',
        'dynamodb' => 'DynamoDB',
        'data bricks' => 'Databricks',
        'databricks' => 'Databricks',
        'delta lake' => 'Delta Lake',
        'spark' => 'Apache Spark',
        'apache spark' => 'Apache Spark',
        'aws lambda' => 'AWS Lambda',
        'lambda' => 'AWS Lambda',
        'aws s3' => 'AWS S3',
        's3' => 'AWS S3',
        'aws sqs' => 'AWS SQS',
        'sqs' => 'AWS SQS',
        'aws sns' => 'AWS SNS',
        'sns' => 'AWS SNS',
        'aws ecs' => 'AWS ECS',
        'ecs' => 'AWS ECS',
        'fargate' => 'AWS Fargate',
        'step functions' => 'AWS Step Functions',
        'kinesis' => 'AWS Kinesis',
        'api gateway' => 'AWS API Gateway',
        'serverless' => 'Serverless Framework',
        'redux' => 'Redux',
        'vuex' => 'Vuex',
        'pinia' => 'Pinia',
        'sentry' => 'Sentry',
        'jira' => 'Jira',
        'vscode' => 'VS Code',
        'visual studio code' => 'VS Code',
        'owasp' => 'OWASP',
        'agile' => 'Agile',
        'scrum' => 'Scrum',
        'kanban' => 'Kanban',
        'microservices' => 'Microservices',
        'micro services' => 'Microservices',
        'micro frontend' => 'Micro Frontends',
        'serverless architecture' => 'Serverless Architecture',
        'event driven' => 'Event-Driven Architecture',
        'event-driven' => 'Event-Driven Architecture',
        'unit testing' => 'Unit Testing',
        'integration testing' => 'Integration Testing',
        'api testing' => 'API Testing',
        'code review' => 'Code Review',
        'mentoring' => 'Mentoring',
        'mentor' => 'Mentoring',
        'collaboration' => 'Collaboration',
        'communication' => 'Communication',
        'leadership' => 'Leadership',
        'problem solving' => 'Problem Solving',
        'technical writing' => 'Technical Writing',
        'git' => 'Git',
        'github' => 'GitHub',
        'gitlab' => 'GitLab',
        'bitbucket' => 'Bitbucket',
    ];

    public function extractSkills(string $title, string $description): array
    {
        $prompt = $this->buildPrompt($title, $description);

        try {
            $response = OpenAI::chat()->create([
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.1,
            ]);

            $content = $response->choices[0]->message->content;
            $decoded = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON from AI: '.$content);
            }

            $skills = $this->parseResponse($decoded);

            return $this->verifySkills($skills, $description);
        } catch (\Exception $e) {
            Log::error('AI agent failed', [
                'error' => $e->getMessage(),
                'job_title' => $title,
            ]);

            return $this->fallbackResponse($title, $description);
        }
    }

    /**
     * Remove any skill not found in the job description text.
     */
    private function verifySkills(array $skills, string $description): array
    {
        $text = ' '.strtolower($description).' ';

        return array_filter($skills, function (array $skill) use ($text) {
            $name = $skill['name'];
            $terms = self::SKILL_TERMS[$name] ?? null;

            if ($terms === null) {
                // Unknown skill — keep it (better to have extra than miss one)
                return true;
            }

            foreach ($terms as $term) {
                if (str_contains($text, $term)) {
                    return true;
                }
            }

            Log::info('Removed unverified skill', ['skill' => $name]);

            return false;
        });
    }

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
You are a skill extraction engine. Given a job posting, extract ONLY the skills, technologies, and tools that are EXPLICITLY mentioned in the text.

## CRITICAL RULES

1. **NO HALLUCINATION** — Extract ONLY what is literally written in the posting. If a technology is NOT mentioned, do NOT include it.

2. **NO DUPLICATES** — Each skill appears ONCE. Use canonical names (e.g., "Express.js" not "Express").

3. **EXTRACT FROM TECH STACK SECTIONS** — Many postings have a "Technical Stack" section. Extract EVERY item listed there.

4. **AWS SERVICES** — Extract specific services when named: Lambda, S3, SQS, SNS, ECS, Fargate, Step Functions, Kinesis, API Gateway, RDS.

5. **DO NOT EXTRACT** — Generic filler, benefits, company info, education requirements, vague terms, salary, location.

## CLASSIFICATIONS (use EXACTLY these names)
- Frontend: UI frameworks, CSS, HTML, browsers, state management, frontend testing
- Backend: Server languages, backend frameworks, APIs, runtimes, serverless
- DevOps: CI/CD, containers, cloud, IaC, monitoring, version control
- Data: Databases, data processing, search engines, ML/AI frameworks
- Soft Skills: Communication, leadership, mentoring, collaboration, methodologies

## OUTPUT FORMAT
{
  "skills": [
    {
      "name": "Canonical Skill Name",
      "classification": "Exact Classification",
      "description": "Why this skill is needed (one sentence)"
    }
  ]
}
PROMPT;
    }

    private function buildPrompt(string $title, string $description): string
    {
        return <<<PROMPT
Extract skills from this job posting. ONLY include technologies explicitly mentioned.

TITLE: {$title}

DESCRIPTION:
{$description}

IMPORTANT: Look for a "Technical Stack" section if it exists — extract every item from it. Do NOT add technologies that are not mentioned.

Return the JSON object now.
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

    private function fallbackResponse(string $title, string $description): array
    {
        $allText = ' '.strtolower("$title $description").' ';

        $knownSkills = [
            'JavaScript' => 'Frontend',
            'TypeScript' => 'Frontend',
            'React' => 'Frontend',
            'Redux' => 'Frontend',
            'Vue' => 'Frontend',
            'Angular' => 'Frontend',
            'Svelte' => 'Frontend',
            'Next.js' => 'Frontend',
            'Nuxt.js' => 'Frontend',
            'HTML' => 'Frontend',
            'CSS' => 'Frontend',
            'Sass' => 'Frontend',
            'Tailwind CSS' => 'Frontend',
            'Bootstrap' => 'Frontend',
            'Material UI' => 'Frontend',
            'PHP' => 'Backend',
            'Python' => 'Backend',
            'Java' => 'Backend',
            'Go' => 'Backend',
            'Rust' => 'Backend',
            'C#' => 'Backend',
            'C++' => 'Backend',
            'Ruby' => 'Backend',
            'Swift' => 'Backend',
            'Kotlin' => 'Backend',
            'Laravel' => 'Backend',
            'Django' => 'Backend',
            'Flask' => 'Backend',
            'FastAPI' => 'Backend',
            'Spring Boot' => 'Backend',
            'Node.js' => 'Backend',
            'Express.js' => 'Backend',
            'ASP.NET' => 'Backend',
            'Ruby on Rails' => 'Backend',
            'REST APIs' => 'Backend',
            'GraphQL' => 'Backend',
            'gRPC' => 'Backend',
            'Serverless Framework' => 'Backend',
            'SQL' => 'Data',
            'PostgreSQL' => 'Data',
            'MySQL' => 'Data',
            'MariaDB' => 'Data',
            'MongoDB' => 'Data',
            'Redis' => 'Data',
            'Elasticsearch' => 'Data',
            'DynamoDB' => 'Data',
            'Databricks' => 'Data',
            'Apache Spark' => 'Data',
            'Delta Lake' => 'Data',
            'Kafka' => 'Data',
            'RabbitMQ' => 'Data',
            'TensorFlow' => 'Data',
            'PyTorch' => 'Data',
            'Scikit-learn' => 'Data',
            'Docker' => 'DevOps',
            'Kubernetes' => 'DevOps',
            'AWS' => 'DevOps',
            'AWS Lambda' => 'DevOps',
            'AWS S3' => 'DevOps',
            'AWS SQS' => 'DevOps',
            'AWS SNS' => 'DevOps',
            'AWS ECS' => 'DevOps',
            'AWS Fargate' => 'DevOps',
            'AWS Step Functions' => 'DevOps',
            'AWS Kinesis' => 'DevOps',
            'AWS API Gateway' => 'DevOps',
            'AWS RDS' => 'DevOps',
            'GCP' => 'DevOps',
            'Azure' => 'DevOps',
            'CI/CD' => 'DevOps',
            'Jenkins' => 'DevOps',
            'GitHub Actions' => 'DevOps',
            'GitLab CI/CD' => 'DevOps',
            'Git' => 'DevOps',
            'GitHub' => 'DevOps',
            'GitLab' => 'DevOps',
            'Linux' => 'DevOps',
            'Nginx' => 'DevOps',
            'Terraform' => 'DevOps',
            'Ansible' => 'DevOps',
            'Jest' => 'Data',
            'React Testing Library' => 'Data',
            'Selenium' => 'Data',
            'Cypress' => 'Data',
            'Playwright' => 'Data',
            'Sentry' => 'DevOps',
            'Communication' => 'Soft Skills',
            'Leadership' => 'Soft Skills',
            'Problem Solving' => 'Soft Skills',
            'Collaboration' => 'Soft Skills',
            'Mentoring' => 'Soft Skills',
            'Team Management' => 'Soft Skills',
            'Technical Writing' => 'Soft Skills',
            'Agile' => 'Soft Skills',
            'Scrum' => 'Soft Skills',
            'Microservices' => 'Backend',
            'Micro Frontends' => 'Frontend',
        ];

        $found = [];
        $usedNames = [];

        foreach ($knownSkills as $skill => $classification) {
            $terms = self::SKILL_TERMS[$skill] ?? [strtolower($skill)];
            foreach ($terms as $term) {
                if (str_contains($allText, $term) && ! in_array(strtolower($skill), $usedNames)) {
                    $found[] = [
                        'name' => $skill,
                        'classification' => $classification,
                        'description' => "Required for {$title}",
                    ];
                    $usedNames[] = strtolower($skill);
                    break;
                }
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
