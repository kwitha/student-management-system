<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
   // app/Models/Course.php
public function students()
{
    return $this->belongsToMany(User::class, 'student_courses')
                ->withPivot('academic_year_id')
                ->withTimestamps();
}

public function academicYear()
{
    return $this->belongsTo(\App\Models\AcademicYear::class, 'academic_year_id');
}


}
