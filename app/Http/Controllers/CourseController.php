<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
class CourseController extends Controller {
    public function index() { return Course::all(); }
    public function show(Course $course) { return $course; }
    public function store(Request $r) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        return Course::create($r->validate(['title'=>'required|string','description'=>'nullable|string','price'=>'nullable|numeric','image'=>'nullable|string','lessons'=>'nullable|array','instructor'=>'nullable|string','rating'=>'nullable|numeric','category'=>'nullable|string','level'=>'nullable|string']));
    }
    public function update(Request $r, Course $course) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $course->update($r->validate(['title'=>'sometimes|string','description'=>'nullable|string','price'=>'nullable|numeric','image'=>'nullable|string','lessons'=>'nullable|array','instructor'=>'nullable|string','rating'=>'nullable|numeric','category'=>'nullable|string','level'=>'nullable|string']));
        return $course;
    }
    public function destroy(Request $r, Course $course) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $course->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
