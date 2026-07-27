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

it('generates a user-scoped pathwise', function () {
    $response = $this->actingAs($this->user)->postJson('/api/pathwise/generate', [
        'title' => 'Test Developer',
        'description' => 'Build web applications',
        'requirements' => 'React, Python, SQL',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['pathwise' => ['skills', 'grouped', 'summary']]);

    $this->assertDatabaseHas('pathwise', [
        'user_id' => $this->user->id,
    ]);
});

it('validates pathwise input', function () {
    $response = $this->actingAs($this->user)->postJson('/api/pathwise/generate', []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'description', 'requirements']);
});

it('lists user pathwise only', function () {
    $this->actingAs($this->user)->postJson('/api/pathwise/generate', [
        'title' => 'Test',
        'description' => 'Build',
        'requirements' => 'React',
    ]);

    $response = $this->actingAs($this->user)->getJson('/api/pathwise');

    $response->assertOk()
        ->assertJsonCount(1);
});

it('shows a specific user pathwise', function () {
    $this->actingAs($this->user)->postJson('/api/pathwise/generate', [
        'title' => 'Test',
        'description' => 'Build',
        'requirements' => 'React',
    ]);

    $response = $this->actingAs($this->user)->getJson('/api/pathwise/1');

    $response->assertOk()
        ->assertJsonStructure(['id', 'user_input', 'generated_plan']);
});

it('returns 404 for non-existent pathwise', function () {
    $response = $this->actingAs($this->user)->getJson('/api/pathwise/999');

    $response->assertNotFound();
});

it('blocks access to other users pathwise', function () {
    $other = User::factory()->create();
    $this->actingAs($other)->postJson('/api/pathwise/generate', [
        'title' => 'Other',
        'description' => 'Build',
        'requirements' => 'React',
    ]);

    $response = $this->actingAs($this->user)->getJson('/api/pathwise/1');

    $response->assertNotFound();
});
