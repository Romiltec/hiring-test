<?php

namespace Tests\Feature;

use App\Models\Exam;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_exams_without_authentication(): void
    {
        Exam::factory()->count(3)->create();

        $response = $this->getJson('/api/exams');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'date',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'current_page',
                'last_page',
                'per_page',
                'total',
            ]);
    }

    public function test_exams_are_sorted_by_date_desc_by_default(): void
    {
        $exam1 = Exam::factory()->create(['date' => '2024-01-01']);
        $exam2 = Exam::factory()->create(['date' => '2024-02-01']);
        $exam3 = Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertEquals($exam3->id, $data[0]['id']); // Most recent first
        $this->assertEquals($exam2->id, $data[1]['id']);
        $this->assertEquals($exam1->id, $data[2]['id']); // Oldest last
    }

    public function test_can_sort_exams_by_date_asc(): void
    {
        $exam1 = Exam::factory()->create(['date' => '2024-01-01']);
        $exam2 = Exam::factory()->create(['date' => '2024-02-01']);
        $exam3 = Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams?sort=date_asc');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertEquals($exam1->id, $data[0]['id']); // Oldest first
        $this->assertEquals($exam2->id, $data[1]['id']);
        $this->assertEquals($exam3->id, $data[2]['id']); // Most recent last
    }

    public function test_can_filter_exams_by_title(): void
    {
        Exam::factory()->create(['title' => 'Mathematics Exam']);
        Exam::factory()->create(['title' => 'Physics Exam']);
        Exam::factory()->create(['title' => 'Chemistry Test']);

        $response = $this->getJson('/api/exams?filter[title]=Math');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertStringContainsString('Mathematics', $data[0]['title']);
    }

    public function test_can_filter_exams_by_exact_date(): void
    {
        Exam::factory()->create(['date' => '2024-01-01']);
        Exam::factory()->create(['date' => '2024-02-01']);
        Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams?filter[date]=2024-02-01');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertStringStartsWith('2024-02-01', $data[0]['date']);
    }

    public function test_can_filter_exams_by_date_range(): void
    {
        Exam::factory()->create(['date' => '2024-01-01']);
        Exam::factory()->create(['date' => '2024-02-15']);
        Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams?filter[date_from]=2024-02-01&filter[date_to]=2024-02-28');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertStringStartsWith('2024-02-15', $data[0]['date']);
    }

    public function test_can_filter_exams_with_date_from_only(): void
    {
        Exam::factory()->create(['date' => '2024-01-01']);
        Exam::factory()->create(['date' => '2024-02-15']);
        Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams?filter[date_from]=2024-02-01');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(2, $data); // Should include Feb 15 and Mar 1
    }

    public function test_can_filter_exams_with_date_to_only(): void
    {
        Exam::factory()->create(['date' => '2024-01-01']);
        Exam::factory()->create(['date' => '2024-02-15']);
        Exam::factory()->create(['date' => '2024-03-01']);

        $response = $this->getJson('/api/exams?filter[date_to]=2024-02-20');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(2, $data); // Should include Jan 1 and Feb 15
    }

    public function test_can_combine_filters_and_sorting(): void
    {
        Exam::factory()->create(['title' => 'Math Exam 1', 'date' => '2024-01-01']);
        Exam::factory()->create(['title' => 'Math Exam 2', 'date' => '2024-02-01']);
        Exam::factory()->create(['title' => 'Physics Exam', 'date' => '2024-01-15']);

        $response = $this->getJson('/api/exams?filter[title]=Math&sort=date_asc');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertCount(2, $data);
        $this->assertEquals('Math Exam 1', $data[0]['title']); // Should be first (older date)
        $this->assertEquals('Math Exam 2', $data[1]['title']); // Should be second (newer date)
    }

    public function test_exams_are_paginated(): void
    {
        Exam::factory()->count(20)->create();

        $response = $this->getJson('/api/exams?per_page=5');

        $response->assertStatus(200)
            ->assertJsonPath('per_page', 5)
            ->assertJsonPath('total', 20)
            ->assertJsonPath('last_page', 4);

        $this->assertCount(5, $response->json('data'));
    }
}
