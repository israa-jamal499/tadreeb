<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Training;
use App\Support\Notify;
use Illuminate\Http\Request;

class TraineeController extends Controller
{
    private function mine(Request $request, Training $t): void
    {
        abort_unless($t->company_id === $request->user()->company->id, 403);
    }

    public function index(Request $request)
    {
        return view('company.trainees', [
            'trainings' => $request->user()->company->trainings()->with('student', 'supervisor', 'application.opportunity')->latest()->get(),
        ]);
    }

    public function show(Request $request, Training $training)
    {
        $this->mine($request, $training);

        return view('company.trainee', ['t' => $training->load('student', 'supervisor', 'attendances', 'application.opportunity')]);
    }

    public function attendance(Request $request, Attendance $attendance, string $decision)
    {
        $this->mine($request, $attendance->training);
        $attendance->update(['status' => $decision === 'approve' ? 'approved' : 'rejected']);
        Notify::send($attendance->training->student, $decision === 'approve' ? 'تم تأكيد حضورك' : 'تم رفض سجل حضور',
            $attendance->date->format('Y-m-d') . ' · ' . $attendance->hours . ' ساعات', route('student.training'));

        return back()->with('success', 'تم تحديث سجل الحضور.');
    }

    public function evaluate(Request $request, Training $training)
    {
        $this->mine($request, $training);
        $data = $request->validate([
            'company_score' => ['required', 'integer', 'min:0', 'max:40'],
            'company_comment' => ['required', 'string', 'max:1500'],
        ], [], ['company_score' => 'علامة الشركة', 'company_comment' => 'ملاحظات التقييم']);
        $training->update($data);
        Notify::send([$training->student, $training->supervisor], 'تقييم الشركة النهائي جاهز', $training->student->name, null);

        return back()->with('success', 'تم حفظ التقييم النهائي.');
    }
}
