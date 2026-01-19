<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicYearController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        $years = AcademicYear::all();
        $registered = $student->academicYears->pluck('id')->toArray();

        return view('student.academic-years.index', compact('years', 'registered'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $student = Auth::user();

        if ($student->academicYears->contains($request->academic_year_id)) {
            return redirect()->back()->with('info', 'You have already registered for this year.');
        }

        $student->academicYears()->attach($request->academic_year_id);

        return redirect()->back()->with('success', 'Academic Year registered successfully.');
    }
}
