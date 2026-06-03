<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    use ApiResponse;

    // public function index()
    // {
    //     $enrollments = Enrollment::with(['student', 'course'])
    //         ->latest()
    //         ->get();

    //     return $this->successResponse(
    //         'Enrollments fetched successfully',
    //         $enrollments
    //     );
    // }

    public function index(Request $request)
{
    $limit = (int) $request->get('limit', 10);

    if ($limit <= 0 || $limit > 100) {
        $limit = 10;
    }

    $query = Enrollment::with(['student', 'course']);

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('student_id', 'LIKE', "%{$search}%")
                ->orWhere('course_id', 'LIKE', "%{$search}%")
                ->orWhereHas('student', function ($studentQuery) use ($search) {
                    $studentQuery->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('course', function ($courseQuery) use ($search) {
                    $courseQuery->where('course_name', 'LIKE', "%{$search}%")
                        ->orWhere('course_code', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
        });
    }

    $enrollments = $query->latest()->paginate($limit);

    return $this->successResponse('Enrollments fetched successfully', [
        'current_page' => $enrollments->currentPage(),
        'total_records' => $enrollments->total(),
        'total_pages' => $enrollments->lastPage(),
        'data' => $enrollments->items(),
    ]);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(function ($query) use ($request) {
                    return $query
                        ->where('student_id', $request->student_id)
                        ->where('course_id', $request->course_id);
                }),
            ],
        ], [
            'course_id.unique' => 'This student is already enrolled in this course.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validation failed',
                $validator->errors(),
                422
            );
        }

        $enrollment = Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
        ]);

        $enrollment->load(['student', 'course']);

        return $this->successResponse(
            'Student enrolled successfully',
            $enrollment,
            201
        );
    }

    public function destroy($id)
    {
        $enrollment = Enrollment::find($id);

        if (!$enrollment) {
            return $this->errorResponse('Enrollment not found', null, 404);
        }

        $enrollment->delete();

        return $this->successResponse('Enrollment removed successfully');
    }
}