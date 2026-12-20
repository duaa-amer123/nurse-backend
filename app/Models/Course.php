<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Course extends Model {
    protected $fillable = ['title','description','price','image','lessons','instructor','rating','category','level'];
    protected $casts = ['lessons' => 'array', 'price' => 'float', 'rating' => 'float'];
}
