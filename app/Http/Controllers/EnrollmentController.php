<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->enrollments()->with('course')->latest()->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $exists = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $data['course_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'أنت مسجل في هذه الدورة مسبقاً'], 422);
        }

        $course = Course::findOrFail($data['course_id']);

        $enrollment = Enrollment::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'status' => 'pending',
            'amount' => $course->price ?? 0,
        ]);

        return response()->json($enrollment->load('course'), 201);
    }
    
    public function update(Request $request, Enrollment $enrollment)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $enrollment->update($data);

        return response()->json($enrollment);
    }
}
