<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Public - Exam Listing
 *
 * Public APIs for browsing available exams
 */
class ExamController extends Controller
{
    /**
     * List available exams
     *
     * Get a paginated list of all available exams with optional filtering and sorting.
     * This endpoint is publicly accessible and does not require authentication.
     *
     * @unauthenticated
     *
     * @queryParam sort string Sort order: date_asc or date_desc. Default: date_desc. Example: date_asc
     * @queryParam filter[title] string Filter exams by title (partial match). Example: Math
     * @queryParam filter[date] string Filter by exact date (Y-m-d format). Example: 2024-06-15
     * @queryParam filter[date_from] string Filter by date from (Y-m-d format). Example: 2024-01-01
     * @queryParam filter[date_to] string Filter by date to (Y-m-d format). Example: 2024-12-31
     * @queryParam per_page integer Number of items per page (default: 15, max: 100). Example: 10
     * @queryParam page integer Page number. Example: 1
     *
     * @response 200 {
     *   "data": [
     *     {
     *       "id": 1,
     *       "title": "Mathematics Final Exam",
     *       "date": "2024-06-15T00:00:00.000000Z",
     *       "created_at": "2024-01-01T00:00:00.000000Z",
     *       "updated_at": "2024-01-01T00:00:00.000000Z"
     *     },
     *     {
     *       "id": 2,
     *       "title": "Physics Midterm",
     *       "date": "2024-05-20T00:00:00.000000Z",
     *       "created_at": "2024-01-02T00:00:00.000000Z",
     *       "updated_at": "2024-01-02T00:00:00.000000Z"
     *     }
     *   ],
     *   "current_page": 1,
     *   "first_page_url": "http://localhost/api/exams?page=1",
     *   "from": 1,
     *   "last_page": 1,
     *   "last_page_url": "http://localhost/api/exams?page=1",
     *   "links": [],
     *   "next_page_url": null,
     *   "path": "http://localhost/api/exams",
     *   "per_page": 15,
     *   "prev_page_url": null,
     *   "to": 2,
     *   "total": 2
     * }
     */
    public function index(Request $request): JsonResponse
    {
        $query = Exam::query();

        // Filter by title
        if ($request->has('filter.title')) {
            $query->where('title', 'like', '%'.$request->input('filter.title').'%');
        }

        // Filter by exact date
        if ($request->has('filter.date')) {
            $query->whereDate('date', $request->input('filter.date'));
        }

        // Filter by date range
        if ($request->has('filter.date_from')) {
            $query->where('date', '>=', $request->input('filter.date_from'));
        }

        if ($request->has('filter.date_to')) {
            $query->where('date', '<=', $request->input('filter.date_to'));
        }

        // Sort by date
        $sort = $request->input('sort', 'date_desc');
        if ($sort === 'date_asc') {
            $query->orderBy('date', 'asc');
        } else {
            $query->orderBy('date', 'desc');
        }

        // Paginate results
        $exams = $query->paginate($request->input('per_page', 15));

        return response()->json($exams);
    }
}
