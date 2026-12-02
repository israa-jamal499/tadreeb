@extends('layouts.guest')
@section('title', $type === 'student' ? 'حساب طالب جديد' : 'تسجيل شركة')
@section('body-class', 'auth-page')

@section('content')
<section class="auth-wrap single">
  <div class="auth-card wide rise">
    <div class="tabs">
      <a href="{{ route('register', 'student') }}" @class(['on' => $type === 'student'])>@include('partials.icon', ['name' => 'cap'])طالب</a>
      <a href="{{ route('register', 'company') }}" @class(['on' => $type === 'company'])>@include('partials.icon', ['name' => 'building'])شركة</a>
    </div>
    <h1>{{ $type === 'student' ? 'إنشاء حساب طالب' : 'تسجيل شركة جديدة' }}</h1>
    @if ($type === 'company')<p class="muted">حساب الشركة بيتفعّل بعد اعتماده من منسق التدريب في الكلية.</p>@endif
    @include('partials.flash')
    <form method="POST" action="{{ route('register', $type) }}" class="form grid2">
      @csrf
      <label class="field"><span>{{ $type === 'student' ? 'الاسم الرباعي' : 'اسم الشركة' }}</span><input name="name" value="{{ old('name') }}" required></label>
      <label class="field"><span>البريد الإلكتروني</span><input type="email" name="email" value="{{ old('email') }}" required dir="ltr"></label>
      @if ($type === 'student')
        <label class="field"><span>الرقم الجامعي</span><input name="university_id" value="{{ old('university_id') }}" required inputmode="numeric" dir="ltr"></label>
        <label class="field"><span>التخصص</span><select name="major" required><option value="">اختر التخصص</option>@foreach ($majors as $m)<option @selected(old('major') === $m)>{{ $m }}</option>@endforeach</select></label>
      @else
        <label class="field"><span>مجال العمل</span><input name="field" value="{{ old('field') }}" required placeholder="مثال: تطوير البرمجيات"></label>
        <label class="field"><span>المدينة</span><input name="city" value="{{ old('city', 'غزة') }}" required></label>
        <label class="field"><span>اسم المشرف الميداني</span><input name="contact_person" value="{{ old('contact_person') }}" required></label>
      @endif
      <label class="field"><span>رقم الجوال</span><input name="phone" value="{{ old('phone') }}" required inputmode="tel" dir="ltr" placeholder="059xxxxxxx"></label>
      @if ($type === 'company')
        <label class="field full"><span>نبذة عن الشركة</span><textarea name="description" rows="3">{{ old('description') }}</textarea></label>
      @endif
      <label class="field"><span>كلمة المرور</span><input type="password" name="password" required dir="ltr"><small class="muted">8 خانات على الأقل، فيها حروف وأرقام</small></label>
      <label class="field"><span>تأكيد كلمة المرور</span><input type="password" name="password_confirmation" required dir="ltr"></label>
      <button class="btn btn-primary block full">إنشاء الحساب</button>
    </form>
    <div class="auth-alt">عندك حساب؟ <a href="{{ route('login') }}">سجّل دخولك</a></div>
  </div>
</section>
@endsection
