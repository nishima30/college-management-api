<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $limit = (int) $request->get('limit', 10);

        if ($limit <= 0 || $limit > 100) {
            $limit = 10;
        }

        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate($limit);

        return $this->successResponse('Students fetched successfully', [
            'current_page' => $students->currentPage(),
            'total_records' => $students->total(),
            'total_pages' => $students->lastPage(),
            'data' => $students->items(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:students,email',
            'phone' => [
                'required',
                'regex:/^[0-9]{10,15}$/',
                'unique:students,phone',
            ],
            'date_of_birth' => 'required|date|before:today',
        ], [
            'phone.regex' => 'Phone number must contain only digits and must be 10 to 15 digits long.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validation failed',
                $validator->errors(),
                422
            );
        }

        $student = Student::create($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'date_of_birth',
        ]));

        return $this->successResponse(
            'Student created successfully',
            $student,
            201
        );
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return $this->errorResponse('Student not found', null, 404);
        }

        return $this->successResponse('Student fetched successfully', $student);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return $this->errorResponse('Student not found', null, 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'phone' => [
                'required',
                'regex:/^[0-9]{10,15}$/',
                Rule::unique('students', 'phone')->ignore($student->id),
            ],
            'date_of_birth' => 'required|date|before:today',
        ], [
            'phone.regex' => 'Phone number must contain only digits and must be 10 to 15 digits long.',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(
                'Validation failed',
                $validator->errors(),
                422
            );
        }

        $student->update($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'date_of_birth',
        ]));

        return $this->successResponse(
            'Student updated successfully',
            $student
        );
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return $this->errorResponse('Student not found', null, 404);
        }

        $student->delete();

        return $this->successResponse('Student deleted successfully');
    }
}