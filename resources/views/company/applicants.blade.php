@extends('layouts.app')
@section('title', 'المتقدمون')

@section('content')
<div class="chips">
  @foreach (['' => 'الكل', 'pending' => 'قيد المراجعة', 'accepted' => 'مقبول', 'rejected' => 'مرفوض'] as $k => $v)
    <a href="{{ $k ? '?status=' . $k : route('company.applicants') }}" @class(['chip', 'on' => request('status', '') === $k])>{{ $v }}</a>
  @endforeach
</div>
<div class="app-list">
  @forelse ($applications as $a)
    <article class="card applicant rise">
      <div class="co-head"><span class="avatar">{{ $a->student->initials() }}</span><div><h3>{{ $a->student->name }}</h3><small class="muted">{{ $a->student->major }} · {{ $a->student->university_id }}</small></div>@include('partials.status', ['s' => $a->status])</div>
      <p class="muted"><b>الفرصة:</b> {{ $a->opportunity->title }}</p>
      @if ($a->note)<blockquote>{{ $a->note }}</blockquote>@endif
      <div class="row-actions">
        @if ($a->status === 'pending')
          <form method="POST" action="{{ route('company.applicants.decide', [$a, 'accept']) }}">@csrf<button class="btn btn-primary sm">@include('partials.icon', ['name' => 'check'])قبول</button></form>
          <form method="POST" action="{{ route('company.applicants.decide', [$a, 'reject']) }}" data-confirm="رفض الطلب؟">@csrf<button class="btn btn-ghost sm">رفض</button></form>
        @endif
        <a href="{{ route('messages.show', $a->student) }}" class="link">@include('partials.icon', ['name' => 'chat'])مراسلة</a>
      </div>
    </article>
  @empty
    <p class="empty card">ما في متقدمين.</p>
  @endforelse
</div>
@endsection
