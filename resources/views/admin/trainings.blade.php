@extends('layouts.app')
@section('title', 'التدريبات')

@section('content')
<div class="chips">
  @foreach (['' => 'الكل', 'unassigned' => 'بدون مشرف', 'completed' => 'مكتملة'] as $k => $v)
    <a href="{{ $k ? '?filter=' . $k : route('admin.trainings') }}" @class(['chip', 'on' => request('filter', '') === $k])>{{ $v }}</a>
  @endforeach
</div>
<section class="card">
  <table class="table">
    <thead><tr><th>الطالب</th><th>الشركة</th><th>التقدّم</th><th>المشرف الأكاديمي</th><th>العلامة</th><th>الحالة</th></tr></thead>
    <tbody>
      @forelse ($trainings as $t)
        <tr>
          <td><b>{{ $t->student->name }}</b><br><small class="muted">{{ $t->student->major }}</small></td>
          <td>{{ $t->company->name }}</td>
          <td style="min-width:180px">@include('partials.progress', ['t' => $t])</td>
          <td>
            <form method="POST" action="{{ route('admin.trainings.assign', $t) }}" class="assign">
              @csrf
              <select name="supervisor_id" onchange="this.form.submit()" @class(['warn' => !$t->supervisor_id])>
                <option value="">— اختر مشرف —</option>
                @foreach ($supervisors as $s)<option value="{{ $s->id }}" @selected($t->supervisor_id === $s->id)>{{ $s->name }} ({{ $s->supervised_count }})</option>@endforeach
              </select>
            </form>
          </td>
          <td>{{ $t->finalGrade() ?? '—' }}</td>
          <td>@include('partials.status', ['s' => $t->status])</td>
        </tr>
      @empty
        <tr><td colspan="6" class="empty">ما في تدريبات.</td></tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection
