<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model {
    protected $fillable = ['name','description'];
    public function questions() { return $this->hasMany(Question::class); }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }}
