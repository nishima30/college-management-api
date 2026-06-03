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

    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])
            ->latest()
            ->get();

        return $this->successResponse(
            'Enrollments fetched successfully',
            $enrollments
        );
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