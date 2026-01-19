<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitRegistrationController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('student.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
        ]);

        $student = auth()->user();
        $student->units()->attach($request->unit_id);

        return redirect()->back()->with('success', 'Unit registered successfully.');
    }
}
