<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Training;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    private function mine(Request $request, Training $t): void
    {
        abort_unless($t->supervisor_id === $request->user()->id, 403);
    }

    public function index(Request $request)
    {
        $trainings = $request->user()->supervised()->with('student', 'company')->withCount([
            'reports as pending_reports' => fn ($q) => $q->whereNull('grade')])->get();

        return view('supervisor.dashboard', ['trainings' => $trainings]);
    }

    public function show(Request $request, Training $training)
    {
        $this->mine($request, $training);

        return view('supervisor.student', ['t' => $training->load('student', 'company', 'attendances', 'reports')]);
    }

    public function review(Request $request, Report $report)
    {
        $this->mine($request, $report->training);
        $data = $request->validate([
            'grade' => ['required', 'integer', 'min:0', 'max:10'],
            'feedback' => ['required', 'string', 'max:1500'],
        ], [], ['grade' => 'العلامة', 'feedback' => 'الملاحظات']);
        $report->update($data);
        Notify::send($report->training->student, 'تم تقييم تقرير الأسبوع ' . $report->week, 'العلامة: ' . $data['grade'] . ' من 10', route('student.training'));

        return back()->with('success', 'تم حفظ تقييم التقرير.');
    }

    public function downloadReport(Request $request, Report $report)
    {
        $this->mine($request, $report->training);
        abort_unless($report->file, 404);

        return Storage::disk('local')->download($report->file, 'report-week-' . $report->week . '.' . pathinfo($report->file, PATHINFO_EXTENSION));
    }

    public function grade(Request $request, Training $training)
    {
        $this->mine($request, $training);
        $data = $request->validate([
            'supervisor_score' => ['required', 'integer', 'min:0', 'max:60'],
            'supervisor_comment' => ['required', 'string', 'max:1500'],
            'complete' => ['nullable', 'boolean'],
        ], [], ['supervisor_score' => 'علامة المشرف', 'supervisor_comment' => 'ملاحظات المشرف']);

        if ($request->boolean('complete') && $training->company_score === null) {
            return back()->with('error', 'ما بتقدر تنهي التدريب قبل ما الشركة تحط تقييمها.');
        }
        $training->update([
            'supervisor_score' => $data['supervisor_score'], 'supervisor_comment' => $data['supervisor_comment'],
            'status' => $request->boolean('complete') ? 'completed' : $training->status,
        ]);
        Notify::send($training->student, $training->status === 'completed' ? 'انتهى تدريبك! العلامة النهائية جاهزة' : 'تم تحديث علامة المشرف', null, route('student.training'));

        return back()->with('success', 'تم حفظ العلامة.');
    }
}
