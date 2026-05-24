<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    // GET /api/students
    public function index()
    {
        $students = Students::all();
        return response()
            ->json($students)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // GET /api/students/{id}
    public function show($id)
    {
        $student = Students::find($id);
        
        if (!$student) {
            return response()
                ->json(['error' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        
        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // POST /api/students
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string',
        ]);

        $student = Students::create($validated);
        
        return response()
            ->json(['success' => 'Student created', 'data' => $student], 201)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // PUT /api/students/{id}
    public function update(Request $request, $id)
    {
        $student = Students::find($id);
        
        if (!$student) {
            return response()
                ->json(['error' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $id,
            'course' => 'required|string',
        ]);

        $student->update($validated);
        
        return response()
            ->json(['success' => 'Student updated', 'data' => $student])
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // PATCH /api/students/{id}
    public function patch(Request $request, $id)
    {
        $student = Students::find($id);
        
        if (!$student) {
            return response()
                ->json(['error' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $id,
            'course' => 'sometimes|string',
        ]);

        $student->update($validated);
        
        return response()
            ->json(['success' => 'Student partially updated', 'data' => $student])
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // DELETE /api/students/{id}
    public function destroy($id)
    {
        $student = Students::find($id);
        
        if (!$student) {
            return response()
                ->json(['error' => 'Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $student->delete();
        
        return response()
            ->json(['success' => 'Student deleted successfully'])
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    // DELETE /api/students
    public function destroyAll()
    {
        $total = Students::count();
        Students::truncate();
        
        return response()
            ->json(['success' => 'All students deleted', 'count' => $total])
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
}