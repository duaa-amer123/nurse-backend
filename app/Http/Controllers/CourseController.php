<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(Course::latest()->paginate(10));
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'image' => 'nullable|string',
                                               'category_id' => 'nullable|exists:categories,id',
        ]);

        return response()->json(Course::create($data), 201);
    }

    public function update(Request $request, Course $course)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'image' => 'nullable|string',
                                               'category_id' => 'nullable|exists:categories,id',
        ]);

        $course->update($data);

        return response()->json($course);
    }
    
    public function show(Course $course)
    {
        return response()->json($course);
    }

    public function destroy(Request $request, Course $course)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'غير مصرح'], 403);
        }

        $course->delete();

        return response()->json(['message' => 'تم الحذف']);
    }
}
