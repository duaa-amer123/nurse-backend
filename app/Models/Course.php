<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'price',
        'lessons',
        'category_id',
        'instructor',
        'rating',
        'category',
        'level',
    ];

    protected $casts = [
        'lessons' => 'array',
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
