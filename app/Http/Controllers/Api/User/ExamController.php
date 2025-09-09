<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group User - My Exams
 *
 * APIs for viewing user's own exams
 */
class ExamController extends Controller
{
    /**
     * Get my exams
     *
     * Get all exams assigned to the authenticated user with their votes.
     *
     * @authenticated
     *
     * @response 200 {
     *   "exams": [
     *     {
     *       "id": 1,
     *       "title": "Mathematics Final Exam",
     *       "date": "2024-06-15",
     *       "vote": 85.5,
     *       "enrolled_at": "2024-01-01T00:00:00.000000Z"
     *     },
     *     {
     *       "id": 2,
     *       "title": "Physics Midterm",
     *       "date": "2024-05-20",
     *       "vote": null,
     *       "enrolled_at": "2024-01-02T00:00:00.000000Z"
     *     }
     *   ]
     * }
     * @response 200 {
     *   "exams": []
     * }
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $exams = $user->exams()->get();

        return response()->json([
            'exams' => $exams->map(function ($exam) {
                return [
                    'id' => $exam->id,
                    'title' => $exam->title,
                    'date' => $exam->date->format('Y-m-d'),
                    'vote' => $exam->pivot->vote,
                    'enrolled_at' => $exam->pivot->created_at,
                ];
            }),
        ]);
    }
}
