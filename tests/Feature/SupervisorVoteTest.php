<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupervisorVoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_assign_vote_to_user_exam(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        $response = $this->actingAs($supervisor)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
                'vote' => 85.5,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Vote assigned successfully',
                'user_id' => $user->id,
                'exam_id' => $exam->id,
                'vote' => 85.5,
            ]);

        $this->assertDatabaseHas('user_exam', [
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'vote' => 85.5,
        ]);
    }

    public function test_supervisor_can_update_existing_vote(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        // First assign a vote
        $user->exams()->attach($exam->id, ['vote' => 70]);

        $response = $this->actingAs($supervisor)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
                'vote' => 90,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Vote updated successfully',
                'user_id' => $user->id,
                'exam_id' => $exam->id,
                'vote' => 90,
            ]);

        $this->assertDatabaseHas('user_exam', [
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'vote' => 90,
        ]);
    }

    public function test_non_supervisor_cannot_assign_vote(): void
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();
        $exam = Exam::factory()->create();

        $response = $this->actingAs($user)
            ->postJson("/api/supervisor/users/{$targetUser->id}/exams/{$exam->id}/vote", [
                'vote' => 85,
            ]);

        $response->assertStatus(403);
    }

    public function test_admin_cannot_assign_vote(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        $response = $this->actingAs($admin)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
                'vote' => 85,
            ]);

        $response->assertStatus(403);
    }

    public function test_vote_assignment_requires_authentication(): void
    {
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        $response = $this->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
            'vote' => 85,
        ]);

        $response->assertStatus(401);
    }

    public function test_vote_must_be_between_0_and_100(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        // Test vote > 100
        $response = $this->actingAs($supervisor)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
                'vote' => 101,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['vote']);

        // Test vote < 0
        $response = $this->actingAs($supervisor)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", [
                'vote' => -1,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['vote']);
    }

    public function test_vote_is_required(): void
    {
        $supervisor = User::factory()->supervisor()->create();
        $user = User::factory()->create();
        $exam = Exam::factory()->create();

        $response = $this->actingAs($supervisor)
            ->postJson("/api/supervisor/users/{$user->id}/exams/{$exam->id}/vote", []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['vote']);
    }
}
