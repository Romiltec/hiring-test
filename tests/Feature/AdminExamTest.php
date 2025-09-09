<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_exam(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/exams', [
                'title' => 'Mathematics Exam',
                'date' => '2024-12-01',
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Exam created successfully')
            ->assertJsonPath('exam.title', 'Mathematics Exam')
            ->assertJsonPath('exam.date', '2024-12-01T00:00:00.000000Z');

        $this->assertDatabaseHas('exams', [
            'title' => 'Mathematics Exam',
        ]);
    }

    public function test_non_admin_cannot_create_exam(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/admin/exams', [
                'title' => 'Mathematics Exam',
                'date' => '2024-12-01',
            ]);

        $response->assertStatus(403);
    }

    public function test_supervisor_cannot_create_exam(): void
    {
        $supervisor = User::factory()->supervisor()->create();

        $response = $this->actingAs($supervisor)
            ->postJson('/api/admin/exams', [
                'title' => 'Mathematics Exam',
                'date' => '2024-12-01',
            ]);

        $response->assertStatus(403);
    }

    public function test_exam_creation_requires_authentication(): void
    {
        $response = $this->postJson('/api/admin/exams', [
            'title' => 'Mathematics Exam',
            'date' => '2024-12-01',
        ]);

        $response->assertStatus(401);
    }

    public function test_exam_creation_validates_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/exams', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'date']);
    }

    public function test_exam_creation_validates_date_format(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->postJson('/api/admin/exams', [
                'title' => 'Mathematics Exam',
                'date' => 'invalid-date',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['date']);
    }
}
