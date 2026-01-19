<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

class GradeController extends Controller
{
    public function index()
    {
        $grades = auth()->user()->grades;
        return view('student.grades.index', compact('grades'));
    }
}
