<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // if you have roles (admin/student)
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --------------------------
    // Relationships
    // --------------------------

    public function courses()
    {
        // Include pivot column 'academic_year_id' for course registrations
        return $this->belongsToMany(
            Course::class,       // related model
            'student_courses',   // pivot table
            'student_id',        // foreign key on pivot table referencing this model
            'course_id'          // foreign key on pivot table referencing related model
        )->withPivot('academic_year_id') // <-- add this line
          ->withTimestamps();
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }

    public function academicYears()
    {
        return $this->belongsToMany(AcademicYear::class, 'student_academic_year');
    }
    // app/Models/User.php
// User has one student profile
public function student()
{
    return $this->hasOne(Student::class);
}


}
