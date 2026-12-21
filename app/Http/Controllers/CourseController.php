<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
class CourseController extends Controller {
        public function index() { if (Course::count() == 0) { foreach ([
        ['title' => 'أساسيات التمريض', 'description' => 'مبادئ الرعاية التمريضية والعلامات الحيوية ومكافحة العدوى', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أساسيات', 'level' => 'مبتدئ', 'lessons' => ['العلامات الحيوية', 'التعقيم ومكافحة العدوى', 'رعاية المريض']],
        ['title' => 'الإسعافات الأولية', 'description' => 'التعامل مع الحالات الطارئة والإنعاش القلبي والجروح والحروق', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'طوارئ', 'level' => 'مبتدئ', 'lessons' => ['الإنعاش القلبي CPR', 'الجروح والنزيف', 'الحروق']],
        ['title' => 'علم الأدوية', 'description' => 'أساسيات الأدوية وطرق إعطائها وحساب الجرعات بأمان', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أدوية', 'level' => 'متوسط', 'lessons' => ['أساسيات الأدوية', 'طرق إعطاء الدواء', 'حساب الجرعات']],
    ] as $c) { Course::create($c); } } return Course::all(); }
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
