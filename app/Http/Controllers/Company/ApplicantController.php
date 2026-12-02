<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Training;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $c = $request->user()->company;

        return view('company.applicants', [
            'applications' => Application::with('student', 'opportunity')
                ->whereIn('opportunity_id', $c->opportunities()->pluck('id'))
                ->when($request->status, fn ($q, $s) => $q->where('status', $s), fn ($q) => $q->where('status', '!=', 'withdrawn'))
                ->latest()->get(),
        ]);
    }

    public function decide(Request $request, Application $application, string $decision)
    {
        $op = $application->opportunity;
        abort_unless($op->company_id === $request->user()->company->id, 403);
        abort_unless($application->status === 'pending', 422);

        if ($decision === 'reject') {
            $application->update(['status' => 'rejected']);
            Notify::send($application->student, 'تحديث على طلبك', 'للأسف لم يتم قبولك في: ' . $op->title, route('student.applications'));

            return back()->with('success', 'تم رفض الطلب.');
        }

        if ($op->acceptedCount() >= $op->seats) {
            return back()->with('error', 'اكتملت مقاعد هذه الفرصة.');
        }
        if ($application->student->trainings()->where('status', 'active')->exists()) {
            return back()->with('error', 'الطالب مقبول بتدريب آخر حاليًا.');
        }

        DB::transaction(function () use ($application, $op) {
            $application->update(['status' => 'accepted']);
            Training::create(['application_id' => $application->id, 'student_id' => $application->student_id,
                'company_id' => $op->company_id, 'hours_required' => $op->hours_required]);
            // باقي طلبات الطالب قيد المراجعة تُسحب تلقائيًا
            Application::where('student_id', $application->student_id)->where('status', 'pending')->update(['status' => 'withdrawn']);
        });

        Notify::send($application->student, 'مبروك! تم قبولك 🎉', $op->title . ' · ' . $op->company->name, route('student.training'));
        Notify::admins('متدرب جديد بحاجة لمشرف أكاديمي', $application->student->name . ' · ' . $op->company->name, route('admin.trainings'));

        return back()->with('success', 'تم قبول الطالب وبدء تدريبه.');
    }
}
