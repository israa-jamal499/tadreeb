<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Training;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'stats' => [
                'companies' => Company::where('status', 'approved')->count(),
                'opportunities' => Opportunity::where('is_open', true)->count(),
                'students' => User::where('role', 'student')->count(),
                'trainings' => Training::count(),
            ],
            'latest' => Opportunity::with('company')->where('is_open', true)
                ->whereHas('company', fn ($q) => $q->where('status', 'approved'))->latest()->take(6)->get(),
        ]);
    }

    /** يوجّه كل مستخدم للوحة الخاصة بدوره */
    public function dashboard()
    {
        return redirect()->route(auth()->user()->role . '.dashboard');
    }
}
