@extends('layouts.app')
@section('title', 'تدريبي')
@section('subtitle', $t->company->name)

@section('content')
<div class="summary-row">
  <div class="card mini rise">@include('partials.icon', ['name' => 'building'])<div><small>الشركة</small><b>{{ $t->company->name }}</b><small>{{ $t->company->contact_person }}</small></div></div>
  <div class="card mini rise" style="--d:.05s">@include('partials.icon', ['name' => 'user'])<div><small>المشرف الأكاديمي</small><b>{{ $t->supervisor->name ?? 'لم يُعيَّن بعد' }}</b>@if ($t->supervisor)<a href="{{ route('messages.show', $t->supervisor) }}">راسله</a>@endif</div></div>
  <div class="card mini wide rise" style="--d:.1s">@include('partials.icon', ['name' => 'clock'])<div class="grow"><small>تقدّم الساعات</small>@include('partials.progress', ['t' => $t])</div></div>
  <div class="card mini rise" style="--d:.15s">@include('partials.icon', ['name' => 'star'])<div><small>العلامة النهائية</small><b>{{ $t->finalGrade() !== null ? $t->finalGrade() . ' / 100' : 'لم تكتمل' }}</b>@include('partials.status', ['s' => $t->status])</div></div>
</div>

<div class="tabs-box" data-tabs>
  <div class="tab-heads"><button class="on" data-tab="att">سجل الحضور</button><button data-tab="rep">التقارير الأسبوعية</button><button data-tab="eval">التقييم</button></div>

  <div class="tab-body on" id="att">
    <div class="grid-main">
      <section class="card">
        <table class="table">
          <thead><tr><th>التاريخ</th><th>الساعات</th><th>المهام</th><th>الحالة</th></tr></thead>
          <tbody>
            @forelse ($t->attendances as $a)
              <tr><td>{{ $a->date->format('Y-m-d') }}</td><td>{{ $a->hours }}</td><td class="muted">{{ $a->tasks }}</td><td>@include('partials.status', ['s' => $a->status])</td></tr>
            @empty
              <tr><td colspan="4" class="empty">ما سجّلت أي حضور بعد.</td></tr>
            @endforelse
          </tbody>
        </table>
      </section>
      @if ($t->status === 'active')
        <section class="card">
          <h3>تسجيل حضور</h3>
          <form method="POST" action="{{ route('student.attendance.store') }}" class="form">
            @csrf
            <label class="field"><span>التاريخ</span><input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required></label>
            <label class="field"><span>عدد الساعات</span><input type="number" name="hours" step="0.5" min="0.5" max="12" value="{{ old('hours', 6) }}" required></label>
            <label class="field"><span>شو اشتغلت اليوم؟</span><textarea name="tasks" rows="3" required>{{ old('tasks') }}</textarea></label>
            <button class="btn btn-primary block">تسجيل</button>
          </form>
        </section>
      @endif
    </div>
  </div>

  <div class="tab-body" id="rep">
    <div class="grid-main">
      <div class="stack">
        @forelse ($t->reports as $r)
          <article class="card report">
            <div class="card-head"><h3>تقرير الأسبوع {{ $r->week }}</h3>@if ($r->grade !== null)<span class="badge green">{{ $r->grade }} / 10</span>@else<span class="badge amber">بانتظار التقييم</span>@endif</div>
            <p class="pre">{{ $r->content }}</p>
            @if ($r->file)<a href="{{ route('student.reports.file', $r) }}" class="link">@include('partials.icon', ['name' => 'file'])تحميل الملف المرفق</a>@endif
            @if ($r->feedback)<div class="feedback"><b>ملاحظات المشرف:</b> {{ $r->feedback }}</div>@endif
          </article>
        @empty
          <p class="empty card">ما رفعت أي تقرير بعد.</p>
        @endforelse
      </div>
      <section class="card">
        <h3>رفع تقرير أسبوعي</h3>
        <form method="POST" action="{{ route('student.reports.store') }}" enctype="multipart/form-data" class="form">
          @csrf
          <label class="field"><span>رقم الأسبوع</span><input type="number" name="week" min="1" max="20" value="{{ old('week', $t->reports->count() + 1) }}" required></label>
          <label class="field"><span>شو تعلمت وأنجزت هالأسبوع؟</span><textarea name="content" rows="6" required minlength="20">{{ old('content') }}</textarea></label>
          <label class="field"><span>ملف مرفق (PDF أو Word، اختياري)</span><input type="file" name="file" accept=".pdf,.doc,.docx"></label>
          <button class="btn btn-primary block">رفع التقرير</button>
        </form>
      </section>
    </div>
  </div>

  <div class="tab-body" id="eval">
    <div class="grid-2">
      <section class="card"><h3>تقييم الشركة <small class="muted">(من 40)</small></h3>
        @if ($t->company_score !== null)<div class="score">{{ $t->company_score }}<small>/40</small></div><p class="pre muted">{{ $t->company_comment }}</p>@else<p class="empty">لم تضع الشركة تقييمها بعد.</p>@endif
      </section>
      <section class="card"><h3>تقييم المشرف الأكاديمي <small class="muted">(من 60)</small></h3>
        @if ($t->supervisor_score !== null)<div class="score">{{ $t->supervisor_score }}<small>/60</small></div><p class="pre muted">{{ $t->supervisor_comment }}</p>@else<p class="empty">لم يضع المشرف علامته بعد.</p>@endif
      </section>
    </div>
  </div>
</div>
@endsection
