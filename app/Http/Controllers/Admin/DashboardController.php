<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Training;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $byMajor = User::where('role', 'student')->selectRaw('major, count(*) as total')->groupBy('major')->pluck('total', 'major');
        $trained = Training::join('users', 'users.id', '=', 'trainings.student_id')
            ->selectRaw('users.major, count(*) as total')->groupBy('users.major')->pluck('total', 'major');

        return view('admin.dashboard', [
            'stats' => [
                ['الطلاب', User::where('role', 'student')->count(), 'users'],
                ['الشركات المعتمدة', Company::where('status', 'approved')->count(), 'building'],
                ['الفرص المفتوحة', Opportunity::where('is_open', true)->count(), 'briefcase'],
                ['تدريبات فعّالة', Training::where('status', 'active')->count(), 'clock'],
                ['طلبات قيد المراجعة', Application::where('status', 'pending')->count(), 'inbox'],
                ['تدريبات بدون مشرف', Training::whereNull('supervisor_id')->count(), 'alert'],
            ],
            'pendingCompanies' => Company::where('status', 'pending')->latest()->get(),
            'unassigned' => Training::with('student', 'company')->whereNull('supervisor_id')->get(),
            'byMajor' => $byMajor,
            'trained' => $trained,
        ]);
    }
}
