<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id', 'id');
    }

    public function CourseSection()
    {
        return $this->hasMany(CourseSection::class);
    }
    public function CourseLecture()
    {
        return $this->hasMany(CourseLecture::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'instructor_id', 'id');
    }

    public function courseGoal()
    {
        return $this->hasMany(CourseGoal::class, 'course_id', 'id');
    }
}
