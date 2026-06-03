<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    use ApiResponse;

    // public function index()
    // {
    //     $courses = Course::latest()->get();

    //     return $this->successResponse(
    //         'Courses fetched successfully',
    //         $courses
    //     );
    // }

    public function index(Request $request)
{
    $limit = (int) $request->get('limit', 10);

    if ($limit <= 0 || $limit > 100) {
        $limit = 10;
    }

    $query = Course::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('course_name', 'LIKE', "%{$search}%")
                ->orWhere('course_code', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    $courses = $query->latest()->paginate($limit);

    return $this->successResponse('Courses fetched successfully', [
        'current_page' => $courses->currentPage(),
        'total_records' => $courses->total(),
        'total_pages' => $courses->lastPage(),
        'data' => $courses->items(),
    ]);
}

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:50|unique:courses,course_code',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validation failed',
                $validator->errors(),
                422
            );
        }

        $course = Course::create($request->only([
            'course_name',
            'course_code',
            'description',
        ]));

        return $this->successResponse(
            'Course created successfully',
            $course,
            201
        );
    }

    public function show($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->errorResponse('Course not found', null, 404);
        }

        return $this->successResponse(
            'Course fetched successfully',
            $course
        );
    }

    public function update(Request $request, $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->errorResponse('Course not found', null, 404);
        }

        $validator = Validator::make($request->all(), [
            'course_name' => 'required|string|max:255',
            'course_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courses', 'course_code')->ignore($course->id),
            ],
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validation failed',
                $validator->errors(),
                422
            );
        }

        $course->update($request->only([
            'course_name',
            'course_code',
            'description',
        ]));

        return $this->successResponse(
            'Course updated successfully',
            $course
        );
    }

    public function destroy($id)
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->errorResponse('Course not found', null, 404);
        }

        $course->delete();

        return $this->successResponse('Course deleted successfully');
    }
}