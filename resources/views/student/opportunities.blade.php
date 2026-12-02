@extends('layouts.app')
@section('title', 'فرص التدريب')

@section('content')
<form class="filters card" method="GET">
  <label class="search">@include('partials.icon', ['name' => 'search'])<input name="q" value="{{ request('q') }}" placeholder="ابحث بعنوان الفرصة أو اسم الشركة"></label>
  <select name="major" onchange="this.form.submit()"><option value="">كل التخصصات</option>@foreach ($majors as $m)<option @selected(request('major') === $m)>{{ $m }}</option>@endforeach</select>
  <button class="btn btn-primary">بحث</button>
</form>
<div class="opp-grid">
  @forelse ($ops as $op)
    <div class="opp-wrap">
      @include('partials.opp-card', ['op' => $op, 'link' => route('student.opportunities.show', $op)])
      @if (in_array($op->id, $appliedIds))<span class="applied">قدّمت عليها ✓</span>@endif
    </div>
  @empty
    <p class="empty card">ما في فرص مطابقة للبحث.</p>
  @endforelse
</div>
{{ $ops->links('partials.pagination') }}
@endsection
