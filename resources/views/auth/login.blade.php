@extends('layouts.guest')
@section('title', 'تسجيل الدخول')
@section('body-class', 'auth-page')

@section('content')
<section class="auth-wrap">
  <div class="auth-card rise">
    <h1>تسجيل الدخول</h1>
    <p class="muted">ادخل لحسابك لمتابعة تدريبك الميداني.</p>
    @include('partials.flash')
    <form method="POST" action="{{ route('login') }}" class="form">
      @csrf
      <label class="field"><span>البريد الإلكتروني</span><input type="email" name="email" value="{{ old('email') }}" required autofocus dir="ltr"></label>
      <label class="field"><span>كلمة المرور</span><input type="password" name="password" required dir="ltr"></label>
      <label class="check"><input type="checkbox" name="remember"> تذكرني</label>
      <button class="btn btn-primary block">تسجيل الدخول</button>
    </form>
    <div class="auth-alt">ما عندك حساب؟ <a href="{{ route('register', 'student') }}">حساب طالب</a> · <a href="{{ route('register', 'company') }}">حساب شركة</a></div>
  </div>
  <aside class="auth-side rise" style="--d:.15s">
    <h3>حسابات تجريبية</h3>
    <p class="muted">كلمة المرور للجميع: <code>password</code></p>
    <ul class="demo">
      <li><b>منسق التدريب</b><code>admin@ucas.test</code></li>
      <li><b>طالب</b><code>student@ucas.test</code></li>
      <li><b>شركة</b><code>company@ucas.test</code></li>
      <li><b>مشرف أكاديمي</b><code>supervisor@ucas.test</code></li>
    </ul>
  </aside>
</section>
@endsection
