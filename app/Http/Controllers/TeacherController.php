<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        return response()->json(Teacher::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
        ]);

        $teacher = Teacher::create($validated);

        return response()->json([
            'message' => 'Teacher Created Successfully',
            'data' => $teacher
        ], 201);
    }

    public function show($id)
    {
        $teacher = Teacher::find($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Teacher Not Found'
            ], 404);
        }

        return response()->json($teacher);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::find($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Teacher Not Found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
        ]);

        $teacher->update($validated);

        return response()->json([
            'message' => 'Teacher Updated Successfully',
            'data' => $teacher
        ]);
    }

    public function destroy($id)
    {
        $teacher = Teacher::find($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Teacher Not Found'
            ], 404);
        }

        $teacher->delete();

        return response()->json([
            'message' => 'Teacher Deleted Successfully'
        ]);
    }
}