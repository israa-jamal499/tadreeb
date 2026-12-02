<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /** الاستخدام: ->middleware(Role::class . ':student') أو ':company,admin' */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user && in_array($user->role, $roles, true), 403, 'ما عندك صلاحية لهذه الصفحة.');

        // الشركة غير المعتمدة تقدر تشوف صفحة الانتظار وتعدّل بياناتها فقط
        if ($user->role === 'company' && optional($user->company)->status !== 'approved'
            && ! $request->routeIs('company.pending', 'company.profile', 'company.profile.update')) {
            return redirect()->route('company.pending');
        }

        return $next($request);
    }
}
