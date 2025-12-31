<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\SubCategory;

class Category extends Model
{
    protected $table = 'categories';
    protected $guarded = [];

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id', 'id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'category_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'instructor_id', 'id');
    }
}
