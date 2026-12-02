<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Opportunity;
use App\Support\Notify;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $ops = Opportunity::with('company')->withCount(['applications as accepted_count' => fn ($q) => $q->where('status', 'accepted')])
            ->whereHas('company', fn ($q) => $q->where('status', 'approved'))
            ->where('is_open', true)->whereDate('deadline', '>=', today())
            ->when($request->major, fn ($q, $m) => $q->where('major', $m))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$s}%"))))
            ->latest()->paginate(9)->withQueryString();

        $appliedIds = $request->user()->applications()->pluck('opportunity_id')->all();

        return view('student.opportunities', ['ops' => $ops, 'majors' => AuthController::MAJORS, 'appliedIds' => $appliedIds]);
    }

    public function show(Request $request, Opportunity $opportunity)
    {
        abort_unless($opportunity->company->status === 'approved', 404);
        $application = $request->user()->applications()->where('opportunity_id', $opportunity->id)->first();

        return view('student.opportunity', ['op' => $opportunity->load('company'), 'application' => $application]);
    }

    public function apply(Request $request, Opportunity $opportunity)
    {
        $me = $request->user();
        abort_unless($opportunity->company->status === 'approved', 404);

        if (! $opportunity->isAvailable()) {
            return back()->with('error', 'هذه الفرصة لم تعد متاحة للتقديم.');
        }
        if ($me->trainings()->where('status', 'active')->exists()) {
            return back()->with('error', 'عندك تدريب فعّال حاليًا، ما بتقدر تقدّم على فرصة جديدة.');
        }
        if ($me->applications()->where('status', 'pending')->count() >= 3) {
            return back()->with('error', 'الحد الأقصى 3 طلبات قيد المراجعة بنفس الوقت.');
        }

        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']], [], ['note' => 'رسالة التقديم']);
        $app = Application::firstOrNew(['opportunity_id' => $opportunity->id, 'student_id' => $me->id]);
        if ($app->exists && $app->status !== 'withdrawn') {
            return back()->with('error', 'قدّمتِ على هذه الفرصة مسبقًا.');
        }
        $app->fill(['note' => $data['note'] ?? null, 'status' => 'pending'])->save();

        Notify::send($opportunity->company->user, 'متقدّم جديد: ' . $me->name, $opportunity->title, route('company.applicants'));

        return redirect()->route('student.applications')->with('success', 'تم إرسال طلبك بنجاح، بالتوفيق!');
    }
}
