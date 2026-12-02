<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public const MAJORS = ['هندسة البرمجيات', 'أمن المعلومات', 'الشبكات', 'برمجة تطبيقات الموبايل', 'تكنولوجيا المعلومات', 'التصميم الجرافيكي', 'إدارة الأعمال'];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);

        if (! Auth::attempt($data, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'البريد أو كلمة المرور غير صحيحة'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(string $type)
    {
        return view('auth.register', ['type' => $type, 'majors' => self::MAJORS]);
    }

    public function register(Request $request, string $type)
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
        if ($type === 'student') {
            $rules += [
                'university_id' => ['required', 'digits_between:6,12', 'unique:users,university_id'],
                'major' => ['required', 'in:' . implode(',', self::MAJORS)],
            ];
        } else {
            $rules += [
                'field' => ['required', 'string', 'max:100'],
                'city' => ['required', 'string', 'max:60'],
                'contact_person' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string', 'max:1000'],
            ];
        }
        $data = $request->validate($rules, [], [
            'name' => $type === 'student' ? 'الاسم' : 'اسم الشركة', 'phone' => 'رقم الجوال', 'university_id' => 'الرقم الجامعي',
            'major' => 'التخصص', 'field' => 'مجال العمل', 'city' => 'المدينة', 'contact_person' => 'المشرف الميداني',
        ]);

        $user = DB::transaction(function () use ($data, $type) {
            $user = User::create([
                'name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'], 'phone' => $data['phone'],
                'role' => $type, 'university_id' => $data['university_id'] ?? null, 'major' => $data['major'] ?? null,
            ]);
            if ($type === 'company') {
                Company::create(['user_id' => $user->id, 'name' => $data['name'], 'field' => $data['field'], 'city' => $data['city'],
                    'contact_person' => $data['contact_person'], 'description' => $data['description'] ?? null]);
                Notify::admins('شركة جديدة بانتظار الاعتماد', $data['name'], route('admin.companies'));
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'أهلًا بك في منصة التدريب الميداني!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
