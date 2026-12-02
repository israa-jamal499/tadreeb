@extends('layouts.app')
@section('title', 'طلابي')
@section('subtitle', 'الطلاب اللي أنت مشرف أكاديمي عليهم')

@section('content')
<div class="trainee-grid">
  @forelse ($trainings as $t)
    <a href="{{ route('supervisor.students.show', $t) }}" class="card trainee rise">
      <div class="co-head"><span class="avatar">{{ $t->student->initials() }}</span><div><h3>{{ $t->student->name }}</h3><small class="muted">{{ $t->company->name }}</small></div>@include('partials.status', ['s' => $t->status])</div>
      @include('partials.progress', ['t' => $t])
      <div class="trainee-foot">
        @if ($t->pending_reports)<span class="badge amber">{{ $t->pending_reports }} تقارير بانتظار التقييم</span>@else<span class="badge green">التقارير مقيّمة</span>@endif
        <span class="muted">العلامة: {{ $t->finalGrade() ?? '—' }}</span>
      </div>
    </a>
  @empty
    <p class="empty card">ما في طلاب معيّنين إلك حاليًا.</p>
  @endforelse
</div>
@endsection
