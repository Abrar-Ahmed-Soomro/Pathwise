<?php

use App\Models\User;
use Database\Seeders\ClassificationSeeder;
use Database\Seeders\JobPostingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);
    $this->user = User::factory()->create();
});

it('lists user jobs only', function () {
    $this->actingAs($this->user)->getJson('/api/jobs')->assertOk()->assertJsonCount(0);

    $this->user->jobPostings()->create([
        'title' => 'My Job',
        'description' => 'Desc',
        'requirements' => 'Req',
    ]);

    $this->actingAs($this->user)->getJson('/api/jobs')->assertOk()->assertJsonCount(1);
});

it('validates job input', function () {
    $response = $this->actingAs($this->user)->postJson('/api/jobs', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'description', 'requirements']);
});

it('creates a user-scoped job posting', function () {
    $response = $this->actingAs($this->user)->postJson('/api/jobs', [
        'title' => 'New Developer',
        'description' => 'A new role',
        'requirements' => 'PHP, Laravel',
    ]);

    $response->assertCreated()
        ->assertJsonFragment(['title' => 'New Developer']);

    $this->assertDatabaseHas('job_postings', [
        'title' => 'New Developer',
        'user_id' => $this->user->id,
    ]);
});

it('blocks unauthenticated access', function () {
    $this->getJson('/api/jobs')->assertUnauthorized();
});
