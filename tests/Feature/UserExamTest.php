<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserExamTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_exams(): void
    {
        $user = User::factory()->create();
        $exam1 = Exam::factory()->create(['title' => 'Math Exam', 'date' => '2024-01-15']);
        $exam2 = Exam::factory()->create(['title' => 'Science Exam', 'date' => '2024-02-15']);

        // Attach exams to user with votes
        $user->exams()->attach($exam1->id, ['vote' => 85]);
        $user->exams()->attach($exam2->id, ['vote' => null]);

        $response = $this->actingAs($user)
            ->getJson('/api/user/exams');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'exams' => [
                    '*' => [
                        'id',
                        'title',
                        'date',
                        'vote',
                        'enrolled_at',
                    ],
                ],
            ])
            ->assertJsonCount(2, 'exams');

        // Check specific exam data
        $examData = $response->json('exams');
        $this->assertEquals('Math Exam', $examData[0]['title']);
        $this->assertEquals(85, $examData[0]['vote']);
    }

    public function test_user_sees_empty_array_when_no_exams(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/user/exams');

        $response->assertStatus(200)
            ->assertJson([
                'exams' => [],
            ]);
    }

    public function test_user_exam_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/user/exams');

        $response->assertStatus(401);
    }

    public function test_users_can_only_see_their_own_exams(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $exam = Exam::factory()->create();

        // Attach exam to both users
        $user1->exams()->attach($exam->id, ['vote' => 80]);
        $user2->exams()->attach($exam->id, ['vote' => 90]);

        $response = $this->actingAs($user1)
            ->getJson('/api/user/exams');

        $response->assertStatus(200);

        $examData = $response->json('exams');
        $this->assertCount(1, $examData);
        $this->assertEquals(80, $examData[0]['vote']); // Should see their own vote, not user2's
    }
}
