@extends('layouts.app')
@section('title', $company->name)
@section('subtitle', $company->field . ' · ' . $company->city)

@section('content')
<div class="stat-grid">
  @foreach ($stats as $i => [$l, $v, $ic])
    <div class="stat-card rise" style="--d:{{ $i * .06 }}s"><span class="st-ic">@include('partials.icon', ['name' => $ic])</span><div><b data-count="{{ $v }}">{{ $v }}</b><small>{{ $l }}</small></div></div>
  @endforeach
</div>
<div class="grid-2">
  <section class="card rise">
    <div class="card-head"><h3>طلبات جديدة</h3><a href="{{ route('company.applicants') }}">الكل</a></div>
    @forelse ($pendingApps as $a)
      <div class="row-item"><div><b>{{ $a->student->name }}</b><small>{{ $a->student->major }} · {{ $a->opportunity->title }}</small></div>
        <div class="row-actions">
          <form method="POST" action="{{ route('company.applicants.decide', [$a, 'accept']) }}">@csrf<button class="btn btn-primary xs">قبول</button></form>
          <form method="POST" action="{{ route('company.applicants.decide', [$a, 'reject']) }}" data-confirm="رفض الطلب؟">@csrf<button class="btn btn-ghost xs">رفض</button></form>
        </div></div>
    @empty
      <p class="empty">ما في طلبات جديدة.</p>
    @endforelse
  </section>
  <section class="card rise" style="--d:.1s">
    <div class="card-head"><h3>المتدربون الحاليون</h3><a href="{{ route('company.trainees') }}">الكل</a></div>
    @forelse ($trainees as $t)
      <a href="{{ route('company.trainees.show', $t) }}" class="row-item link"><div class="grow"><b>{{ $t->student->name }}</b>@include('partials.progress', ['t' => $t])</div><span class="go">←</span></a>
    @empty
      <p class="empty">ما في متدربين حاليًا.</p>
    @endforelse
  </section>
</div>
@endsection
