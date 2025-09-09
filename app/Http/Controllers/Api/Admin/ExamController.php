<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Admin - Exam Management
 *
 * APIs for managing exams (Admin only)
 */
class ExamController extends Controller
{
    /**
     * Create a new exam
     *
     * Create a new exam in the system. Only accessible by admin users.
     *
     * @authenticated
     *
     * @bodyParam title string required The exam title. Example: Mathematics Final Exam
     * @bodyParam date string required The exam date in Y-m-d format. Example: 2024-06-15
     *
     * @response 201 {
     *   "message": "Exam created successfully",
     *   "exam": {
     *     "id": 1,
     *     "title": "Mathematics Final Exam",
     *     "date": "2024-06-15T00:00:00.000000Z",
     *     "created_at": "2024-01-01T00:00:00.000000Z",
     *     "updated_at": "2024-01-01T00:00:00.000000Z"
     *   }
     * }
     * @response 422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "title": ["The title field is required."],
     *     "date": ["The date field is required."]
     *   }
     * }
     * @response 403 {
     *   "message": "Forbidden. You do not have the required role."
     * }
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
        ]);

        $exam = Exam::create($validated);

        return response()->json([
            'message' => 'Exam created successfully',
            'exam' => $exam,
        ], 201);
    }
}
