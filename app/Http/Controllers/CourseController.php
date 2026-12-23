<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(Course::latest()->get());
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'lessons' => 'nullable|array',
            'category_id' => 'nullable|exists:categories,id',
            'instructor' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'category' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
        ]);

        $course = Course::create($data);

        return response()->json($course, 201);
    }

    public function show($id)
    {
        $course = Course::findOrFail($id);

        return response()->json($course);
    }

    public function update(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $course = Course::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'lessons' => 'nullable|array',
            'category_id' => 'nullable|exists:categories,id',
            'instructor' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'category' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:255',
        ]);

        $course->update($data);

        return response()->json($course);
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json(['message' => 'Course deleted']);
    }
}
