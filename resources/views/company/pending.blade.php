@extends('layouts.app')
@section('title', 'حسابك قيد المراجعة')

@section('content')
<div class="card empty-hero rise">
  @include('partials.icon', ['name' => $company && $company->status === 'rejected' ? 'alert' : 'clock', 'class' => 'big-ic'])
  @if ($company && $company->status === 'rejected')
    <h2>لم يتم اعتماد الشركة</h2>
    <p class="muted">تواصل مع منسق التدريب الميداني لمعرفة التفاصيل وتعديل البيانات.</p>
  @else
    <h2>شكرًا لتسجيلك، {{ $company->name ?? '' }}</h2>
    <p class="muted">حساب الشركة بانتظار اعتماد منسق التدريب في الكلية. رح يوصلك إشعار أول ما ينعتمد، وبعدها بتقدر تنشر فرص التدريب.</p>
  @endif
  <div class="hero-btns"><a href="{{ route('company.profile') }}" class="btn btn-ghost">مراجعة بيانات الشركة</a><a href="{{ route('messages.index') }}" class="btn btn-primary">راسل المنسق</a></div>
</div>
@endsection
