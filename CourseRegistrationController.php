<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class CourseRegistrationController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        $academicYears = AcademicYear::where('active', 1)->get();

        return view('student.courses.index', compact('courses', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $student = auth()->user()->student;

        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }

        // Prevent duplicate registration
        if ($student->courses()
            ->wherePivot('course_id', $request->course_id)
            ->wherePivot('academic_year_id', $request->academic_year_id)
            ->exists()) {
            return back()->with('error', 'You are already registered for this course.');
        }

        $student->courses()->attach(
            $request->course_id,
            ['academic_year_id' => $request->academic_year_id]
        );

        return back()->with('success', 'Course registered successfully.');
    }
}
