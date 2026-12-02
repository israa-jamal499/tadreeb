@extends('layouts.app')
@section('title', $t->student->name)
@section('subtitle', $t->application->opportunity->title)

@section('content')
<div class="summary-row">
  <div class="card mini wide">@include('partials.icon', ['name' => 'clock'])<div class="grow"><small>الساعات</small>@include('partials.progress', ['t' => $t])</div></div>
  <div class="card mini">@include('partials.icon', ['name' => 'user'])<div><small>المشرف الأكاديمي</small><b>{{ $t->supervisor->name ?? 'لم يُعيَّن' }}</b></div></div>
  <div class="card mini">@include('partials.icon', ['name' => 'chat'])<div><small>تواصل</small><a href="{{ route('messages.show', $t->student) }}">راسل المتدرب</a></div></div>
</div>
<div class="grid-main">
  <section class="card">
    <h3>سجل الحضور</h3>
    <table class="table">
      <thead><tr><th>التاريخ</th><th>الساعات</th><th>المهام</th><th>الحالة</th><th></th></tr></thead>
      <tbody>
        @forelse ($t->attendances as $a)
          <tr>
            <td>{{ $a->date->format('Y-m-d') }}</td><td>{{ $a->hours }}</td><td class="muted">{{ $a->tasks }}</td>
            <td>@include('partials.status', ['s' => $a->status])</td>
            <td class="actions">@if ($a->status === 'pending')
              <form method="POST" action="{{ route('company.attendance.decide', [$a, 'approve']) }}">@csrf<button class="icon-btn ok" title="تأكيد">@include('partials.icon', ['name' => 'check'])</button></form>
              <form method="POST" action="{{ route('company.attendance.decide', [$a, 'reject']) }}">@csrf<button class="icon-btn bad" title="رفض">@include('partials.icon', ['name' => 'x'])</button></form>
            @endif</td>
          </tr>
        @empty
          <tr><td colspan="5" class="empty">ما في سجلات حضور.</td></tr>
        @endforelse
      </tbody>
    </table>
  </section>
  <section class="card">
    <h3>التقييم النهائي من الشركة</h3>
    <form method="POST" action="{{ route('company.trainees.evaluate', $t) }}" class="form">
      @csrf
      <label class="field"><span>العلامة (من 40)</span><input type="number" name="company_score" min="0" max="40" value="{{ old('company_score', $t->company_score) }}" required></label>
      <label class="field"><span>ملاحظات عن أداء المتدرب</span><textarea name="company_comment" rows="5" required>{{ old('company_comment', $t->company_comment) }}</textarea></label>
      <button class="btn btn-primary block">حفظ التقييم</button>
    </form>
  </section>
</div>
@endsection
