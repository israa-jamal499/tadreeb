<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Support\Notify;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.companies', [
            'companies' => Company::with('user')->withCount('opportunities', 'trainings')
                ->when($request->status, fn ($q, $s) => $q->where('status', $s))
                ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")->latest()->get(),
        ]);
    }

    public function decide(Request $request, Company $company, string $decision)
    {
        $company->update(['status' => $decision === 'approve' ? 'approved' : 'rejected']);
        Notify::send($company->user, $decision === 'approve' ? 'تم اعتماد شركتك 🎉' : 'لم يتم اعتماد الشركة',
            $decision === 'approve' ? 'صار فيك تنشر فرص تدريب للطلاب.' : 'تواصل مع منسق التدريب للتفاصيل.', route('dashboard'));

        return back()->with('success', 'تم تحديث حالة الشركة.');
    }
}
