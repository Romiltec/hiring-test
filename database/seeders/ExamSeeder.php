<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create exams
        $exams = Exam::factory(10)->create();

        // Assign some exams to users with votes
        $users = User::all();

        foreach ($users as $user) {
            // Each user takes 2-5 random exams
            $userExams = $exams->random(rand(2, 5));

            foreach ($userExams as $exam) {
                $user->exams()->attach($exam->id, [
                    'vote' => rand(0, 1) ? rand(60, 100) : null, // Some exams have votes, some don't
                ]);
            }
        }
    }
}
