@extends('layouts.app')
@section('title', $t->student->name)
@section('subtitle', $t->company->name . ' · ' . $t->student->university_id)

@section('content')
<div class="summary-row">
  <div class="card mini wide">@include('partials.icon', ['name' => 'clock'])<div class="grow"><small>الساعات المؤكدة من الشركة</small>@include('partials.progress', ['t' => $t])</div></div>
  <div class="card mini">@include('partials.icon', ['name' => 'building'])<div><small>تقييم الشركة</small><b>{{ $t->company_score !== null ? $t->company_score . ' / 40' : 'لم يُضَف' }}</b></div></div>
  <div class="card mini">@include('partials.icon', ['name' => 'chat'])<div><small>تواصل</small><a href="{{ route('messages.show', $t->student) }}">راسل الطالب</a> · <a href="{{ route('messages.show', $t->company->user_id) }}">راسل الشركة</a></div></div>
</div>

<div class="grid-main">
  <div class="stack">
    <h3 class="section-title">التقارير الأسبوعية</h3>
    @forelse ($t->reports as $r)
      <article class="card report">
        <div class="card-head"><h3>الأسبوع {{ $r->week }}</h3><small class="muted">{{ $r->created_at->format('Y-m-d') }}</small></div>
        <p class="pre">{{ $r->content }}</p>
        @if ($r->file)<a href="{{ route('supervisor.reports.file', $r) }}" class="link">@include('partials.icon', ['name' => 'file'])تحميل الملف</a>@endif
        <form method="POST" action="{{ route('supervisor.reports.review', $r) }}" class="form inline-form">
          @csrf
          <label class="field sm"><span>العلامة /10</span><input type="number" name="grade" min="0" max="10" value="{{ $r->grade }}" required></label>
          <label class="field grow"><span>ملاحظاتك</span><input name="feedback" value="{{ $r->feedback }}" required></label>
          <button class="btn btn-primary sm">{{ $r->grade !== null ? 'تحديث' : 'تقييم' }}</button>
        </form>
      </article>
    @empty
      <p class="empty card">الطالب لم يرفع تقارير بعد.</p>
    @endforelse
  </div>
  <div class="stack">
    <section class="card">
      <h3>العلامة النهائية</h3>
      <p class="muted">40 من الشركة + 60 من المشرف الأكاديمي.</p>
      @if ($t->company_comment)<div class="feedback"><b>ملاحظات الشركة:</b> {{ $t->company_comment }}</div>@endif
      <form method="POST" action="{{ route('supervisor.students.grade', $t) }}" class="form">
        @csrf
        <label class="field"><span>علامتك (من 60)</span><input type="number" name="supervisor_score" min="0" max="60" value="{{ old('supervisor_score', $t->supervisor_score) }}" required></label>
        <label class="field"><span>ملاحظاتك النهائية</span><textarea name="supervisor_comment" rows="4" required>{{ old('supervisor_comment', $t->supervisor_comment) }}</textarea></label>
        @if ($t->status === 'active')<label class="check"><input type="checkbox" name="complete" value="1"> إنهاء التدريب واعتماد العلامة</label>@endif
        <button class="btn btn-primary block">حفظ</button>
      </form>
      @if ($t->finalGrade() !== null)<div class="score big">{{ $t->finalGrade() }}<small>/100</small></div>@endif
    </section>
    <section class="card">
      <h3>آخر سجلات الحضور</h3>
      @foreach ($t->attendances->take(6) as $a)
        <div class="row-item"><div><b>{{ $a->date->format('Y-m-d') }} · {{ $a->hours }} ساعات</b><small>{{ \Illuminate\Support\Str::limit($a->tasks, 60) }}</small></div>@include('partials.status', ['s' => $a->status])</div>
      @endforeach
    </section>
  </div>
</div>
@endsection
