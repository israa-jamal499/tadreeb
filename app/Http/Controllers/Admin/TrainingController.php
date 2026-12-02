<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\User;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.trainings', [
            'trainings' => Training::with('student', 'company', 'supervisor')
                ->when($request->filter === 'unassigned', fn ($q) => $q->whereNull('supervisor_id'))
                ->when($request->filter === 'completed', fn ($q) => $q->where('status', 'completed'))
                ->latest()->get(),
            'supervisors' => User::where('role', 'supervisor')->withCount('supervised')->orderBy('name')->get(),
        ]);
    }

    public function assign(Request $request, Training $training)
    {
        $data = $request->validate(['supervisor_id' => ['required', Rule::exists('users', 'id')->where('role', 'supervisor')]]);
        $training->update($data);
        $sup = User::find($data['supervisor_id']);
        Notify::send($sup, 'تم تعيينك مشرفًا لطالب جديد', $training->student->name . ' · ' . $training->company->name, route('supervisor.students.show', $training));
        Notify::send($training->student, 'تم تعيين مشرفك الأكاديمي', $sup->name, route('student.training'));

        return back()->with('success', 'تم تعيين المشرف.');
    }
}
