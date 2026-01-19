<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'registration_number',
        'current_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   public function courses()
{
    return $this->belongsToMany(
        \App\Models\Course::class,
        'student_courses',
        'student_id',
        'course_id'
    )->withPivot('academic_year_id')
     ->withTimestamps()
     ->with('academicYear'); // optional for eager loading
}

}
