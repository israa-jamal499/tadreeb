<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrainingController extends Controller
{
    private function training(Request $request)
    {
        $t = $request->user()->activeTraining();
        abort_unless($t, 404, 'لا يوجد تدريب حالي.');

        return $t;
    }

    public function show(Request $request)
    {
        $t = $request->user()->activeTraining();
        if (! $t) {
            return redirect()->route('student.opportunities')->with('error', 'ما عندك تدريب حالي، قدّمي على فرصة أولًا.');
        }

        return view('student.training', ['t' => $t->load('company.user', 'supervisor', 'attendances', 'reports')]);
    }

    public function storeAttendance(Request $request)
    {
        $t = $this->training($request);
        abort_if($t->status === 'completed', 422, 'التدريب منتهي.');
        $data = $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:' . $t->created_at->toDateString()],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:12'],
            'tasks' => ['required', 'string', 'min:5', 'max:1000'],
        ], ['date.after_or_equal' => 'التاريخ لازم يكون بعد بداية التدريب.'], ['date' => 'التاريخ', 'hours' => 'عدد الساعات', 'tasks' => 'المهام']);

        if ($t->attendances()->whereDate('date', $data['date'])->exists()) {
            return back()->withInput()->with('error', 'سجّلتِ حضور هاليوم مسبقًا.');
        }
        $t->attendances()->create($data);
        Notify::send($t->company->user, 'سجل حضور جديد بانتظار التأكيد', $request->user()->name . ' · ' . $data['date'], route('company.trainees.show', $t));

        return back()->with('success', 'تم تسجيل الحضور، بانتظار تأكيد الشركة.');
    }

    public function storeReport(Request $request)
    {
        $t = $this->training($request);
        $data = $request->validate([
            'week' => ['required', 'integer', 'min:1', 'max:20'],
            'content' => ['required', 'string', 'min:20', 'max:5000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ], [], ['week' => 'رقم الأسبوع', 'content' => 'محتوى التقرير', 'file' => 'الملف']);

        if ($t->reports()->where('week', $data['week'])->exists()) {
            return back()->withInput()->with('error', 'رفعتِ تقرير هالأسبوع مسبقًا.');
        }
        // الملفات تُحفظ بمجلد خاص غير عام، وتُنزّل فقط عبر صلاحيات
        $data['file'] = $request->hasFile('file') ? $request->file('file')->store('reports', 'local') : null;
        $t->reports()->create($data);
        Notify::send($t->supervisor, 'تقرير أسبوعي جديد', $request->user()->name . ' · الأسبوع ' . $data['week'], $t->supervisor ? route('supervisor.students.show', $t) : null);

        return back()->with('success', 'تم رفع التقرير.');
    }

    public function downloadReport(Request $request, Report $report)
    {
        abort_unless($report->training->student_id === $request->user()->id && $report->file, 404);

        return Storage::disk('local')->download($report->file, 'report-week-' . $report->week . '.' . pathinfo($report->file, PATHINFO_EXTENSION));
    }
}
