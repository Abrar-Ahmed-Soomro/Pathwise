<?php

use Database\Seeders\ClassificationSeeder;
use Database\Seeders\JobPostingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists all jobs', function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);

    $response = $this->getJson('/api/jobs');

    $response->assertOk()
        ->assertJsonCount(5);
});

it('validates job input', function () {
    $response = $this->postJson('/api/jobs', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'description', 'requirements']);
});

it('creates a job posting', function () {
    $response = $this->postJson('/api/jobs', [
        'title' => 'New Developer',
        'description' => 'A new role',
        'requirements' => 'PHP, Laravel',
    ]);

    $response->assertCreated()
        ->assertJsonFragment(['title' => 'New Developer']);

    $this->assertDatabaseHas('job_postings', ['title' => 'New Developer']);
});
