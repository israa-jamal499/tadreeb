@extends('layouts.app')
@section('title', $op->title)
@section('subtitle', $op->company->name)

@section('content')
<div class="grid-main">
  <section class="card rise">
    <h3>وصف الفرصة</h3>
    <p class="pre">{{ $op->description }}</p>
    <div class="facts">
      <div>@include('partials.icon', ['name' => 'cap'])<small>التخصص</small><b>{{ $op->major }}</b></div>
      <div>@include('partials.icon', ['name' => 'clock'])<small>الساعات المطلوبة</small><b>{{ $op->hours_required }} ساعة</b></div>
      <div>@include('partials.icon', ['name' => 'users'])<small>المقاعد</small><b>{{ $op->seats }} (المتبقي {{ max($op->seats - $op->acceptedCount(), 0) }})</b></div>
      <div>@include('partials.icon', ['name' => 'calendar'])<small>بداية التدريب</small><b>{{ $op->start_date->format('Y-m-d') }}</b></div>
      <div>@include('partials.icon', ['name' => 'alert'])<small>آخر موعد للتقديم</small><b>{{ $op->deadline->format('Y-m-d') }}</b></div>
      <div>@include('partials.icon', ['name' => 'map'])<small>المدينة</small><b>{{ $op->company->city }}</b></div>
    </div>
  </section>
  <aside class="stack">
    <section class="card rise" style="--d:.1s">
      <div class="co-head"><span class="co-logo lg">{{ mb_substr($op->company->name, 0, 1) }}</span><div><h3>{{ $op->company->name }}</h3><small class="muted">{{ $op->company->field }}</small></div></div>
      <p class="muted">{{ $op->company->description }}</p>
      <small class="muted">المشرف الميداني: {{ $op->company->contact_person }}</small>
    </section>
    <section class="card rise" style="--d:.2s">
      @if ($application && $application->status !== 'withdrawn')
        <h3>حالة طلبك</h3>
        @include('partials.status', ['s' => $application->status])
        <p class="muted">قدّمت بتاريخ {{ $application->created_at->format('Y-m-d') }}</p>
      @elseif ($op->isAvailable())
        <h3>قدّم على الفرصة</h3>
        <form method="POST" action="{{ route('student.opportunities.apply', $op) }}" class="form">
          @csrf
          <label class="field"><span>رسالة قصيرة للشركة (اختياري)</span><textarea name="note" rows="4" maxlength="1000" placeholder="ليش أنت مناسب لهالفرصة؟ مهاراتك، مشاريعك...">{{ old('note') }}</textarea></label>
          <button class="btn btn-primary block">إرسال الطلب</button>
        </form>
      @else
        <h3>التقديم مغلق</h3><p class="muted">انتهى موعد التقديم أو اكتملت المقاعد.</p>
      @endif
    </section>
  </aside>
</div>
@endsection
