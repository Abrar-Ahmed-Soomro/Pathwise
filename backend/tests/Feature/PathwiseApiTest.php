<?php

use Database\Seeders\ClassificationSeeder;
use Database\Seeders\JobPostingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ClassificationSeeder::class);
    $this->seed(JobPostingSeeder::class);
});

it('generates a pathwise', function () {
    $response = $this->postJson('/api/pathwise/generate', [
        'title' => 'Test Developer',
        'description' => 'Build web applications',
        'requirements' => 'React, Python, SQL',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['pathwise' => ['skills', 'grouped', 'summary']]);
});

it('validates pathwise input', function () {
    $response = $this->postJson('/api/pathwise/generate', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'description', 'requirements']);
});

it('lists past pathwise', function () {
    $this->postJson('/api/pathwise/generate', [
        'title' => 'Test Developer',
        'description' => 'Build web applications',
        'requirements' => 'React, Python, SQL',
    ]);

    $response = $this->getJson('/api/pathwise');

    $response->assertOk()
        ->assertJsonCount(1);
});

it('shows a specific pathwise', function () {
    $this->postJson('/api/pathwise/generate', [
        'title' => 'Test Developer',
        'description' => 'Build web applications',
        'requirements' => 'React, Python, SQL',
    ]);

    $response = $this->getJson('/api/pathwise/1');

    $response->assertOk()
        ->assertJsonStructure(['id', 'user_input', 'generated_plan']);
});

it('returns 404 for non-existent pathwise', function () {
    $response = $this->getJson('/api/pathwise/999');

    $response->assertNotFound();
});
