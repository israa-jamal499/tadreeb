<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $c = $request->user()->company;

        return view('company.dashboard', [
            'company' => $c,
            'stats' => [
                ['الفرص المنشورة', $c->opportunities()->count(), 'briefcase'],
                ['طلبات جديدة', Application::whereIn('opportunity_id', $c->opportunities()->pluck('id'))->where('status', 'pending')->count(), 'inbox'],
                ['متدربين حاليين', $c->trainings()->where('status', 'active')->count(), 'users'],
                ['حضور بانتظار التأكيد', Attendance::whereIn('training_id', $c->trainings()->pluck('id'))->where('status', 'pending')->count(), 'clock'],
            ],
            'pendingApps' => Application::with('student', 'opportunity')->whereIn('opportunity_id', $c->opportunities()->pluck('id'))
                ->where('status', 'pending')->latest()->take(5)->get(),
            'trainees' => $c->trainings()->with('student')->where('status', 'active')->get(),
        ]);
    }

    public function pending(Request $request)
    {
        $c = $request->user()->company;
        if ($c && $c->status === 'approved') {
            return redirect()->route('company.dashboard');
        }

        return view('company.pending', ['company' => $c]);
    }

    public function profile(Request $request)
    {
        return view('company.profile', ['company' => $request->user()->company]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'field' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:60'],
            'contact_person' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $request->user()->company->update($data);
        $request->user()->update(['name' => $data['name']]);

        return back()->with('success', 'تم حفظ بيانات الشركة.');
    }
}
