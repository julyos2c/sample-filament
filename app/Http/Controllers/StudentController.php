<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Display all students with their teacher
    public function index()
    {
        return response()->json(
            Student::with('teacher')->get()
        );
    }

    // Store a new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'name'       => 'required|string|max:255',
            'course'     => 'required|string|max:255',
            'age'        => 'required|integer|min:1',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student Created Successfully',
            'data' => $student->load('teacher')
        ], 201);
    }

    // Display one student
    public function show($id)
    {
        $student = Student::with('teacher')->find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student Not Found'
            ], 404);
        }

        return response()->json($student);
    }

    // Update student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student Not Found'
            ], 404);
        }

        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'name'       => 'required|string|max:255',
            'course'     => 'required|string|max:255',
            'age'        => 'required|integer|min:1',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student Updated Successfully',
            'data' => $student->load('teacher')
        ]);
    }

    // Delete student
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student Not Found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Student Deleted Successfully'
        ]);
    }
}