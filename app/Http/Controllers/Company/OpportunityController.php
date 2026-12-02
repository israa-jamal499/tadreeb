<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    private function mine(Request $request, Opportunity $op): void
    {
        abort_unless($op->company_id === $request->user()->company->id, 403);
    }

    public function index(Request $request)
    {
        return view('company.opportunities', [
            'ops' => $request->user()->company->opportunities()->withCount([
                'applications', 'applications as accepted_count' => fn ($q) => $q->where('status', 'accepted')])->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('company.opportunity-form', ['op' => new Opportunity(['seats' => 2, 'hours_required' => 120, 'is_open' => true]), 'majors' => AuthController::MAJORS]);
    }

    public function store(Request $request)
    {
        $request->user()->company->opportunities()->create($this->validated($request));

        return redirect()->route('company.opportunities.index')->with('success', 'تم نشر الفرصة.');
    }

    public function edit(Request $request, Opportunity $opportunity)
    {
        $this->mine($request, $opportunity);

        return view('company.opportunity-form', ['op' => $opportunity, 'majors' => AuthController::MAJORS]);
    }

    public function update(Request $request, Opportunity $opportunity)
    {
        $this->mine($request, $opportunity);
        $opportunity->update($this->validated($request));

        return redirect()->route('company.opportunities.index')->with('success', 'تم تعديل الفرصة.');
    }

    public function destroy(Request $request, Opportunity $opportunity)
    {
        $this->mine($request, $opportunity);
        if ($opportunity->applications()->where('status', 'accepted')->exists()) {
            $opportunity->update(['is_open' => false]);

            return back()->with('success', 'الفرصة فيها متدربين مقبولين، فتم إغلاقها بدل حذفها.');
        }
        $opportunity->delete();

        return back()->with('success', 'تم حذف الفرصة.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:3000'],
            'major' => ['required', 'in:' . implode(',', AuthController::MAJORS)],
            'seats' => ['required', 'integer', 'min:1', 'max:50'],
            'hours_required' => ['required', 'integer', 'min:40', 'max:600'],
            'start_date' => ['required', 'date'],
            'deadline' => ['required', 'date', 'before_or_equal:start_date'],
        ], ['deadline.before_or_equal' => 'آخر موعد للتقديم لازم يكون قبل بداية التدريب.'], [
            'title' => 'عنوان الفرصة', 'description' => 'الوصف', 'major' => 'التخصص', 'seats' => 'عدد المقاعد',
            'hours_required' => 'الساعات المطلوبة', 'start_date' => 'تاريخ البدء', 'deadline' => 'آخر موعد للتقديم',
        ]);

        return $data + ['is_open' => $request->boolean('is_open')];
    }
}
