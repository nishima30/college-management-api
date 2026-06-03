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

    public function index()
    {
        $courses = Course::latest()->get();

        return $this->successResponse(
            'Courses fetched successfully',
            $courses
        );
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