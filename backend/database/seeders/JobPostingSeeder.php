<?php

namespace Database\Seeders;

use App\Models\Classification;
use App\Models\JobPosting;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class JobPostingSeeder extends Seeder
{
    public function run(): void
    {
        $frontend = Classification::where('name', 'Frontend')->first();
        $backend = Classification::where('name', 'Backend')->first();
        $devops = Classification::where('name', 'DevOps')->first();
        $data = Classification::where('name', 'Data')->first();
        $soft = Classification::where('name', 'Soft Skills')->first();

        $skills = [
            'Git' => ['classification_id' => $devops->id, 'description' => 'Version control system for tracking code changes'],
            'JavaScript' => ['classification_id' => $frontend->id, 'description' => 'Core programming language for web development'],
            'REST APIs' => ['classification_id' => $backend->id, 'description' => 'Designing and consuming RESTful web services'],
            'SQL' => ['classification_id' => $data->id, 'description' => 'Querying and managing relational databases'],
            'Communication' => ['classification_id' => $soft->id, 'description' => 'Effective verbal and written communication skills'],
            'React' => ['classification_id' => $frontend->id, 'description' => 'JavaScript library for building user interfaces'],
            'Docker' => ['classification_id' => $devops->id, 'description' => 'Container platform for deploying applications'],
            'Python' => ['classification_id' => $backend->id, 'description' => 'Versatile programming language for backend and data'],
            'TypeScript' => ['classification_id' => $frontend->id, 'description' => 'Typed superset of JavaScript for large-scale apps'],
            'Kubernetes' => ['classification_id' => $devops->id, 'description' => 'Container orchestration for production deployments'],
            'GraphQL' => ['classification_id' => $backend->id, 'description' => 'Query language for flexible API data fetching'],
            'Redis' => ['classification_id' => $backend->id, 'description' => 'In-memory data store for caching and sessions'],
        ];

        $skillModels = [];
        foreach ($skills as $name => $attrs) {
            $skillModels[$name] = Skill::firstOrCreate(['name' => $name], $attrs);
        }

        $jobs = [
            [
                'title' => 'Frontend Developer',
                'description' => 'Build responsive web applications using modern JavaScript frameworks. Collaborate with designers to implement pixel-perfect UIs.',
                'requirements' => 'Experience with React, TypeScript, and responsive design. Strong HTML/CSS skills.',
                'skills' => ['Git', 'JavaScript', 'React', 'TypeScript', 'Communication'],
            ],
            [
                'title' => 'Backend Developer',
                'description' => 'Design and build scalable server-side applications and RESTful APIs. Work with databases and cloud infrastructure.',
                'requirements' => 'Proficiency in Python or Node.js, SQL databases, and API design.',
                'skills' => ['Git', 'REST APIs', 'SQL', 'Python', 'Docker'],
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => 'Manage CI/CD pipelines, containerized deployments, and cloud infrastructure. Ensure high availability and reliability.',
                'requirements' => 'Experience with Docker, Kubernetes, and infrastructure-as-code.',
                'skills' => ['Git', 'Docker', 'Kubernetes', 'SQL', 'Communication'],
            ],
            [
                'title' => 'Data Engineer',
                'description' => 'Build and maintain data pipelines. Work with large datasets and ensure data quality and availability.',
                'requirements' => 'Strong SQL skills, experience with Python, and data pipeline tools.',
                'skills' => ['Git', 'Python', 'SQL', 'REST APIs', 'Communication'],
            ],
            [
                'title' => 'Full Stack Developer',
                'description' => 'Develop both frontend and backend features. Work across the entire stack from UI to database.',
                'requirements' => 'Proficiency in JavaScript, React, Python, and SQL.',
                'skills' => ['Git', 'JavaScript', 'React', 'Python', 'REST APIs'],
            ],
        ];

        foreach ($jobs as $jobData) {
            $skills = $jobData['skills'];
            unset($jobData['skills']);

            $job = JobPosting::create($jobData);
            $job->skills()->attach(
                array_map(fn ($name) => $skillModels[$name]->id, $skills)
            );
        }
    }
}
