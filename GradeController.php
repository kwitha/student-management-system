<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Grade; // make sure you have a Grade model

class GradeController extends Controller
{
    // Show the student's grades
    public function index()
    {
        $student = Auth::user();

        // Assuming you have a relationship: User -> Grades
        // If your model is different, adjust accordingly
        $grades = $student->grades; 

        return view('student.grades.index', compact('grades'));
    }
}
