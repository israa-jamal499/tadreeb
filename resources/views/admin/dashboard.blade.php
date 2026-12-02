@extends('layouts.app')
@section('title', 'لوحة المتابعة')
@section('subtitle', 'نظرة عامة على التدريب الميداني')

@section('content')
<div class="stat-grid six">
  @foreach ($stats as $i => [$l, $v, $ic])
    <div class="stat-card rise" style="--d:{{ $i * .05 }}s"><span class="st-ic">@include('partials.icon', ['name' => $ic])</span><div><b data-count="{{ $v }}">{{ $v }}</b><small>{{ $l }}</small></div></div>
  @endforeach
</div>
<div class="grid-2">
  <section class="card rise">
    <div class="card-head"><h3>شركات بانتظار الاعتماد</h3><a href="{{ route('admin.companies') }}">الكل</a></div>
    @forelse ($pendingCompanies as $c)
      <div class="row-item"><div><b>{{ $c->name }}</b><small>{{ $c->field }} · {{ $c->city }}</small></div>
        <div class="row-actions">
          <form method="POST" action="{{ route('admin.companies.decide', [$c, 'approve']) }}">@csrf<button class="btn btn-primary xs">اعتماد</button></form>
          <form method="POST" action="{{ route('admin.companies.decide', [$c, 'reject']) }}" data-confirm="رفض الشركة؟">@csrf<button class="btn btn-ghost xs">رفض</button></form>
        </div></div>
    @empty
      <p class="empty">ما في شركات جديدة.</p>
    @endforelse
  </section>
  <section class="card rise" style="--d:.1s">
    <div class="card-head"><h3>متدربين بدون مشرف</h3><a href="{{ route('admin.trainings', ['filter' => 'unassigned']) }}">تعيين</a></div>
    @forelse ($unassigned as $t)
      <div class="row-item"><div><b>{{ $t->student->name }}</b><small>{{ $t->company->name }}</small></div><a href="{{ route('admin.trainings', ['filter' => 'unassigned']) }}" class="link">عيّن مشرف</a></div>
    @empty
      <p class="empty">كل المتدربين عندهم مشرفين 👍</p>
    @endforelse
  </section>
</div>
<section class="card rise" style="--d:.15s">
  <div class="card-head"><h3>الطلاب حسب التخصص</h3><span class="legend"><i class="l1"></i>مسجّلين <i class="l2"></i>بدأوا التدريب</span></div>
  <div class="bars">
    @php($max = max(1, $byMajor->max() ?? 1))
    @foreach ($byMajor as $major => $total)
      <div class="bar-row"><span>{{ $major ?: 'غير محدد' }}</span>
        <div class="bar-track"><i class="b1" style="--w: {{ $total / $max * 100 }}%"></i><i class="b2" style="--w: {{ ($trained[$major] ?? 0) / $max * 100 }}%"></i></div>
        <b>{{ $trained[$major] ?? 0 }} / {{ $total }}</b></div>
    @endforeach
  </div>
</section>
@endsection
