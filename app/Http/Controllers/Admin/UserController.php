<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.users', [
            'users' => User::when($request->role, fn ($q, $r) => $q->where('role', $r))
                ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('university_id', 'like', "%{$s}%")))
                ->orderBy('role')->orderBy('name')->paginate(20)->withQueryString(),
            'majors' => AuthController::MAJORS,
        ]);
    }

    /** المنسق يضيف المشرفين الأكاديميين (ما في تسجيل ذاتي للمشرفين) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'university_id' => ['required', 'string', 'max:20', 'unique:users,university_id'],
            'major' => ['required', 'in:' . implode(',', AuthController::MAJORS)],
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ], [], ['name' => 'الاسم', 'university_id' => 'الرقم الوظيفي', 'major' => 'القسم']);
        User::create($data + ['role' => 'supervisor']);

        return back()->with('success', 'تمت إضافة المشرف.');
    }
}
