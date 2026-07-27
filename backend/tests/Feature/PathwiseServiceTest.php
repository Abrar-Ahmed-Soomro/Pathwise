<?php

use App\Services\PathwiseService;
use Database\Seeders\ClassificationSeeder;
use Database\Seeders\JobPostingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);
});

it('computes dataset scores correctly', function () {
    $service = app(PathwiseService::class);
    $scores = $service->computeDatasetScores();

    expect($scores)->toBeArray();
    expect($scores)->toHaveKey('Git');
    expect($scores['Git']['frequency'])->toBe(5);
    expect($scores['Git']['demand'])->toBe('common');
});

it('classifies demand correctly', function () {
    $service = app(PathwiseService::class);
    $scores = $service->computeDatasetScores();

    expect($scores['Git']['demand'])->toBe('common');
    expect($scores['Python']['demand'])->toBe('mostly_required');
    expect($scores['Kubernetes']['demand'])->toBe('rare');
});

it('generates pathwise with fallback skills', function () {
    $service = app(PathwiseService::class);
    $plan = $service->generate([
        'title' => 'Test Developer',
        'description' => 'Build apps with React and Python',
        'requirements' => 'React, Python, SQL, Docker',
    ]);

    expect($plan)->toBeArray();
    expect($plan)->toHaveKey('skills');
    expect($plan)->toHaveKey('grouped');
    expect($plan)->toHaveKey('summary');
    expect($plan['skills'])->not->toBeEmpty();
});

it('orders pathwise with common first', function () {
    $service = app(PathwiseService::class);
    $plan = $service->generate([
        'title' => 'Test Developer',
        'description' => 'Build apps',
        'requirements' => 'React, Python',
    ]);

    $skills = $plan['skills'];
    $firstDemand = $skills[0]['demand'];
    expect($firstDemand)->toBe('common');
});

it('stores generated pathwise in database', function () {
    $service = app(PathwiseService::class);
    $service->generate([
        'title' => 'Test Developer',
        'description' => 'Build apps',
        'requirements' => 'React, Python',
    ]);

    $this->assertDatabaseHas('pathwise', [
        'user_input' => json_encode([
            'title' => 'Test Developer',
            'description' => 'Build apps',
            'requirements' => 'React, Python',
        ]),
    ]);
});
