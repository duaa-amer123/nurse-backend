<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Question extends Model {
    protected $fillable = ['category_id','question','options','correct_answer','explanation'];
    protected $casts = ['options' => 'array'];
    public function category() { return $this->belongsTo(Category::class); }
}
