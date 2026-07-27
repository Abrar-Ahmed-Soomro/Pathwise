<?php

use App\Models\Classification;
use App\Models\JobPosting;
use App\Models\Skill;
use Database\Seeders\ClassificationSeeder;
use Database\Seeders\JobPostingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds classifications', function () {
    $this->seed(ClassificationSeeder::class);

    expect(Classification::count())->toBe(5);
    expect(Classification::pluck('name')->toArray())->toEqual([
        'Frontend', 'Backend', 'DevOps', 'Data', 'Soft Skills',
    ]);
});

it('seeds 5 job postings with skills', function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);

    expect(JobPosting::count())->toBe(5);
    expect(Skill::count())->toBeGreaterThan(0);

    foreach (JobPosting::with('skills')->get() as $job) {
        expect($job->skills->count())->toBeGreaterThanOrEqual(1);
    }
});

it('seeds common skill Git in all jobs', function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);

    $git = Skill::where('name', 'Git')->first();
    expect($git)->not->toBeNull();
    expect($git->jobPostings()->count())->toBe(5);
});

it('seeds mostly required skills in most jobs', function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);

    $python = Skill::where('name', 'Python')->first();
    expect($python->jobPostings()->count())->toBeGreaterThanOrEqual(3);
});

it('seeds rare skills in few jobs', function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);

    $kubernetes = Skill::where('name', 'Kubernetes')->first();
    expect($kubernetes->jobPostings()->count())->toBe(1);
});
