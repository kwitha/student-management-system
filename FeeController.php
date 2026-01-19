<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    /**
     * Display all fees for the logged-in student.
     */
    public function index()
    {
        $student = Auth::user();

        // Get all fees for this student
        $fees = $student->fees ?? collect(); // fallback to empty collection if none

        return view('student.fees.index', compact('fees'));
    }

    /**
     * Pay a fee (mark as paid).
     */
    public function pay(Request $request)
    {
        $request->validate([
            'fee_id' => 'required|exists:fees,id',
        ]);

        $student = Auth::user();

        // Find the fee belonging to this student
        $fee = $student->fees()->findOrFail($request->fee_id);

        // Mark as paid
        $fee->paid = true;
        $fee->save();

        return redirect()->back()->with('success', 'Fee paid successfully.');
    }
}
