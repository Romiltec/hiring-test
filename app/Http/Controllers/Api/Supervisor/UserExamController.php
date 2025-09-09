<?php

namespace App\Http\Controllers\Api\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\User;
use App\Models\UserExam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Supervisor - Vote Management
 *
 * APIs for managing exam votes (Supervisor only)
 */
class UserExamController extends Controller
{
    /**
     * Assign or update a vote
     *
     * Assign a vote to a user's exam or update an existing vote. Only accessible by supervisor users.
     *
     * @authenticated
     *
     * @urlParam user integer required The ID of the user. Example: 1
     * @urlParam exam integer required The ID of the exam. Example: 1
     *
     * @bodyParam vote numeric required The vote score (0-100). Example: 85.5
     *
     * @response 200 {
     *   "message": "Vote assigned successfully",
     *   "user_id": 1,
     *   "exam_id": 1,
     *   "vote": 85.5
     * }
     * @response 200 {
     *   "message": "Vote updated successfully",
     *   "user_id": 1,
     *   "exam_id": 1,
     *   "vote": 90
     * }
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "vote": ["The vote must be between 0 and 100."]
     *   }
     * }
     * @response 403 {
     *   "message": "Forbidden. You do not have the required role."
     * }
     * @response 404 {
     *   "message": "User or exam not found."
     * }
     */
    public function assignVote(Request $request, User $user, Exam $exam): JsonResponse
    {
        $validated = $request->validate([
            'vote' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        // Check if the user has this exam
        $userExam = UserExam::where('user_id', $user->id)
            ->where('exam_id', $exam->id)
            ->first();

        if (! $userExam) {
            // If not, attach the exam to the user with the vote
            $user->exams()->attach($exam->id, ['vote' => $validated['vote']]);
            $message = 'Vote assigned successfully';
        } else {
            // If yes, update the vote
            $userExam->update(['vote' => $validated['vote']]);
            $message = 'Vote updated successfully';
        }

        return response()->json([
            'message' => $message,
            'user_id' => $user->id,
            'exam_id' => $exam->id,
            'vote' => $validated['vote'],
        ]);
    }
}
