<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class StudentController extends Controller
{
    // Show all students
    public function index()
    {
        $students = User::whereHas('student')->get(); // only users who are students
        return view('admin.students.index', compact('students'));
    }

    // View courses registered by a student
    public function viewCourses($id)
    {
        $user = User::findOrFail($id);

        $student = $user->student;

        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }

        // Get all courses registered by the student
        $courses = $student->courses()->with('academicYear')->get(); 

        return view('admin.students.courses', compact('student', 'courses'));
    }
}
