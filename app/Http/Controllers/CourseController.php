<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
class CourseController extends Controller {
            public function index() { foreach ([
        ['title' => 'أساسيات التمريض', 'description' => 'مبادئ الرعاية التمريضية والعلامات الحيوية ومكافحة العدوى', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أساسيات', 'level' => 'مبتدئ', 'lessons' => ['العلامات الحيوية', 'التعقيم ومكافحة العدوى', 'رعاية المريض']],
        ['title' => 'الإسعافات الأولية', 'description' => 'التعامل مع الحالات الطارئة والإنعاش القلبي والجروح والحروق', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'طوارئ', 'level' => 'مبتدئ', 'lessons' => ['الإنعاش القلبي CPR', 'الجروح والنزيف', 'الحروق']],
        ['title' => 'علم الأدوية', 'description' => 'أساسيات الأدوية وطرق إعطائها وحساب الجرعات بأمان', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أدوية', 'level' => 'متوسط', 'lessons' => ['أساسيات الأدوية', 'طرق إعطاء الدواء', 'حساب الجرعات']],
        ['title' => 'تمريض الطوارئ', 'description' => 'التعامل مع الحالات الحرجة وتقييم الطوارئ بسرعة', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'طوارئ', 'level' => 'متقدم', 'lessons' => ['تقييم الطوارئ', 'الصدمة', 'التسمم']],
        ['title' => 'تشريح الجسم', 'description' => 'أجهزة الجسم ووظائفها الأساسية للممرض', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أساسيات', 'level' => 'مبتدئ', 'lessons' => ['الجهاز القلبي', 'الجهاز التنفسي', 'الجهاز الهضمي']],
        ['title' => 'تمريض النساء والولادة', 'description' => 'رعاية الحامل ومراحل الولادة وما بعدها', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'نساء', 'level' => 'متوسط', 'lessons' => ['رعاية الحامل', 'مراحل الولادة', 'رعاية ما بعد الولادة']],
        ['title' => 'تمريض الأطفال', 'description' => 'رعاية الأطفال وحديثي الولادة والتطعيمات', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أطفال', 'level' => 'متوسط', 'lessons' => ['حديثي الولادة', 'التطعيمات', 'أمراض الأطفال']],
        ['title' => 'الصحة النفسية', 'description' => 'التعامل مع المرضى النفسيين والدعم النفسي', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'نفسية', 'level' => 'متوسط', 'lessons' => ['أساسيات الصحة النفسية', 'القلق والاكتئاب', 'الدعم النفسي']],
        ['title' => 'سحب الدم والتحاليل', 'description' => 'سحب الدم والفحوصات المخبرية الشائعة', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'مختبر', 'level' => 'مبتدئ', 'lessons' => ['أنواع الأنابيب', 'طريقة سحب الدم', 'التحاليل الشائعة']],
        ['title' => 'تمريض العناية المركزة ICU', 'description' => 'رعاية الحالات الحرجة وأجهزة العناية المركزة', 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'عناية مركزة', 'level' => 'متقدم', 'lessons' => ['أجهزة العناية المركزة', 'مراقبة المريض الحرج', 'التنفس الصناعي']],
    ] as $c) { Course::updateOrCreate(['title' => $c['title']], $c); } return Course::all(); }
    
    
        
        
        return Course:: all();
    }
    public function destroy(Request $r, Course $course) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $course->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
