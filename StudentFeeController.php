<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index()
    {
        $student = auth()->user();
        $totalFees = $student->courses->sum('fee');
        $paid = $student->payments->sum('amount');
        $balance = $totalFees - $paid;

        return view('student.fees.index', compact('totalFees', 'paid', 'balance'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        // TODO: integrate M-Pesa payment here
        // For now, just record a dummy payment
        auth()->user()->payments()->create(['amount' => $request->amount]);

        return redirect()->back()->with('success', 'Payment successful.');
    }
}
