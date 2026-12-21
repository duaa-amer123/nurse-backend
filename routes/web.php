<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return response()->json(['message' => 'Unauthenticated'], 401);
})->name('login');

Route::get('/seed-courses', function () {
    $courses = [
        ['title' => 'أساسيات التمريض', 'description' => 'العلامات الحيوية والتعقيم ورعاية المريض', 'price' => 0, 'image' => '', 'lessons' => ['العلامات الحيوية', 'التعقيم ومكافحة العدوى', 'رعاية المريض'], 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أساسيات', 'level' => 'مبتدئ'],
        ['title' => 'الإسعافات الأولية', 'description' => 'الإنعاش والجروح والحروق', 'price' => 0, 'image' => '', 'lessons' => ['الإنعاش القلبي CPR', 'الجروح والنزيف', 'الحروق'], 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'طوارئ', 'level' => 'مبتدئ'],
        ['title' => 'علم الأدوية', 'description' => 'أنواع الأدوية وطرق إعطائها وحساب الجرعات', 'price' => 0, 'image' => '', 'lessons' => ['أساسيات الأدوية', 'طرق إعطاء الدواء', 'حساب الجرعات'], 'instructor' => 'دعاء', 'rating' => 5, 'category' => 'أدوية', 'level' => 'متوسط'],
    ];
    foreach ($courses as $course) {
        Course::updateOrCreate(['title' => $course['title']], $course);
    }
    return response()->json(['message' => 'seeded', 'count' => Course::count()]);
});
