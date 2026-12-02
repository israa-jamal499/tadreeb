<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        return view('student.applications', [
            'applications' => $request->user()->applications()->with('opportunity.company')->latest()->get(),
        ]);
    }

    public function withdraw(Request $request, Application $application)
    {
        abort_unless($application->student_id === $request->user()->id, 403);
        abort_unless($application->status === 'pending', 422);
        $application->update(['status' => 'withdrawn']);

        return back()->with('success', 'تم سحب الطلب.');
    }
}
