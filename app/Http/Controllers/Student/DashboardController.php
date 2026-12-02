<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();
        $training = $me->activeTraining()?->load('company', 'supervisor');

        return view('student.dashboard', [
            'training' => $training,
            'applications' => $me->applications()->with('opportunity.company')->latest()->take(5)->get(),
            'suggested' => Opportunity::with('company')->where('is_open', true)->where('major', $me->major)
                ->whereHas('company', fn ($q) => $q->where('status', 'approved'))
                ->whereDate('deadline', '>=', today())->latest()->take(3)->get(),
        ]);
    }
}
