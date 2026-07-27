<?php

use App\Models\Classification;
use App\Models\JobPosting;
use App\Models\Pathwise;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a classification', function () {
    $classification = Classification::create(['name' => 'Frontend']);

    expect($classification)->toBeInstanceOf(Classification::class)
        ->and($classification->name)->toBe('Frontend');
});

it('has skills relationship', function () {
    $classification = Classification::create(['name' => 'Backend']);
    Skill::create(['name' => 'PHP', 'classification_id' => $classification->id]);

    expect($classification->skills)->toHaveCount(1)
        ->and($classification->skills->first()->name)->toBe('PHP');
});

it('creates a job posting', function () {
    $user = User::factory()->create();
    $job = $user->jobPostings()->create([
        'title' => 'Developer',
        'description' => 'A dev job',
        'requirements' => 'PHP, MySQL',
    ]);

    expect($job)->toBeInstanceOf(JobPosting::class)
        ->and($job->title)->toBe('Developer')
        ->and($job->user_id)->toBe($user->id);
});

it('has skills relationship for job posting', function () {
    $classification = Classification::create(['name' => 'Backend']);
    $skill = Skill::create(['name' => 'PHP', 'classification_id' => $classification->id]);
    $user = User::factory()->create();
    $job = $user->jobPostings()->create([
        'title' => 'Developer',
        'description' => 'A dev job',
        'requirements' => 'PHP',
    ]);
    $job->skills()->attach($skill->id);

    expect($job->skills)->toHaveCount(1)
        ->and($job->skills->first()->name)->toBe('PHP');
});

it('creates a skill with classification', function () {
    $classification = Classification::create(['name' => 'DevOps']);
    $skill = Skill::create([
        'name' => 'Docker',
        'classification_id' => $classification->id,
        'description' => 'Container platform',
    ]);

    expect($skill->classification)->toBeInstanceOf(Classification::class)
        ->and($skill->classification->name)->toBe('DevOps');
});

it('creates a pathwise with json casts and user', function () {
    $user = User::factory()->create();
    $pathwise = Pathwise::create([
        'user_input' => ['title' => 'Test'],
        'generated_plan' => ['skills' => []],
        'user_id' => $user->id,
    ]);

    expect($pathwise->user_input)->toBeArray()
        ->and($pathwise->generated_plan)->toBeArray()
        ->and($pathwise->user_id)->toBe($user->id);
});

it('user has skills relationship', function () {
    $user = User::factory()->create();
    $classification = Classification::create(['name' => 'Frontend']);
    $skill = Skill::create(['name' => 'React', 'classification_id' => $classification->id]);
    $user->skills()->attach($skill->id);

    expect($user->skills)->toHaveCount(1)
        ->and($user->skills->first()->name)->toBe('React');
});

it('user has job postings relationship', function () {
    $user = User::factory()->create();
    $user->jobPostings()->create([
        'title' => 'My Job',
        'description' => 'Desc',
        'requirements' => 'Req',
    ]);

    expect($user->jobPostings)->toHaveCount(1);
});

it('user has pathwise relationship', function () {
    $user = User::factory()->create();
    Pathwise::create([
        'user_input' => ['title' => 'Test'],
        'generated_plan' => ['skills' => []],
        'user_id' => $user->id,
    ]);

    expect($user->pathwise)->toHaveCount(1);
});
