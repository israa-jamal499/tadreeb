@extends('layouts.app')
@section('title', 'أهلًا ' . explode(' ', auth()->user()->name)[0])
@section('subtitle', auth()->user()->major . ' · ' . auth()->user()->university_id)

@section('content')
@if ($training)
  <div class="card training-hero rise">
    <div>
      <span class="kicker">تدريبك الحالي</span>
      <h2>{{ $training->application->opportunity->title ?? 'تدريب ميداني' }}</h2>
      <p class="muted">{{ $training->company->name }} · المشرف الأكاديمي: {{ $training->supervisor->name ?? 'لم يُعيَّن بعد' }}</p>
      @include('partials.progress', ['t' => $training])
    </div>
    <a href="{{ route('student.training') }}" class="btn btn-primary">سجّلي حضور اليوم</a>
  </div>
@else
  <div class="card empty-hero rise">
    @include('partials.icon', ['name' => 'briefcase', 'class' => 'big-ic'])
    <h2>لسا ما بدأتِ تدريبك</h2>
    <p class="muted">تصفّحي الفرص المناسبة لتخصصك وقدّمي على حتى 3 فرص بنفس الوقت.</p>
    <a href="{{ route('student.opportunities') }}" class="btn btn-primary">تصفّح فرص التدريب</a>
  </div>
@endif

<div class="grid-2">
  <section class="card rise" style="--d:.1s">
    <div class="card-head"><h3>آخر طلباتي</h3><a href="{{ route('student.applications') }}">الكل</a></div>
    @forelse ($applications as $a)
      <div class="row-item"><div><b>{{ $a->opportunity->title }}</b><small>{{ $a->opportunity->company->name }}</small></div>@include('partials.status', ['s' => $a->status])</div>
    @empty
      <p class="empty">ما قدّمتِ على أي فرصة بعد.</p>
    @endforelse
  </section>
  <section class="card rise" style="--d:.2s">
    <div class="card-head"><h3>فرص مقترحة لتخصصك</h3><a href="{{ route('student.opportunities', ['major' => auth()->user()->major]) }}">المزيد</a></div>
    @forelse ($suggested as $op)
      <a href="{{ route('student.opportunities.show', $op) }}" class="row-item link"><div><b>{{ $op->title }}</b><small>{{ $op->company->name }} · {{ $op->hours_required }} ساعة</small></div><span class="go">←</span></a>
    @empty
      <p class="empty">لا توجد فرص جديدة لتخصصك حاليًا.</p>
    @endforelse
  </section>
</div>
@endsection
