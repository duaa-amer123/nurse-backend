<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
public function up(): void
{
$now = now();
DB::table('categories')
->insertOrIgnore([
['id'=>1,'name'=>'Nursing Basics',
'description'=>'Basic nursing',
'created_at'=>$now,
'updated_at'=>$now],
['id'=>2,'name'=>'Emergency',
'description'=>'Emergency care',
'created_at'=>$now,
'updated_at'=>$now],
['id'=>3,'name'=>'Pediatrics',
'description'=>'Child care',
'created_at'=>$now,
'updated_at'=>$now],
]);
DB::table('courses')
->insertOrIgnore([
['title'=>'Nursing Fundamentals',
'description'=>'Learn basics',
'instructor'=>'Dr. Ahmed',
'category'=>'Nursing Basics',
'level'=>'Beginner','price'=>49.99,
'rating'=>4.8,'category_id'=>1,
'created_at'=>$now,
'updated_at'=>$now],
['title'=>'Emergency Care',
'description'=>'Emergency skills',
'instructor'=>'Dr. Sara',
'category'=>'Emergency',
'level'=>'Intermediate',
'price'=>79.99,'rating'=>4.9,
'category_id'=>2,
'created_at'=>$now,
'updated_at'=>$now],
['title'=>'Pediatric Nursing',
'description'=>'Care for children',
'instructor'=>'Dr. Mona',
'category'=>'Pediatrics',
'level'=>'Beginner','price'=>59.99,
'rating'=>4.7,'category_id'=>3,
'created_at'=>$now,
'updated_at'=>$now],
]);
}
public function down(): void
{
}
};
