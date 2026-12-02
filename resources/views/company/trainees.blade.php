@extends('layouts.app')
@section('title', 'المتدربون')

@section('content')
<div class="trainee-grid">
  @forelse ($trainings as $t)
    <a href="{{ route('company.trainees.show', $t) }}" class="card trainee rise">
      <div class="co-head"><span class="avatar">{{ $t->student->initials() }}</span><div><h3>{{ $t->student->name }}</h3><small class="muted">{{ $t->application->opportunity->title }}</small></div>@include('partials.status', ['s' => $t->status])</div>
      @include('partials.progress', ['t' => $t])
      <small class="muted">المشرف الأكاديمي: {{ $t->supervisor->name ?? 'لم يُعيَّن' }}</small>
    </a>
  @empty
    <p class="empty card">ما في متدربين بعد.</p>
  @endforelse
</div>
@endsection
