@extends('layouts.app')
@section('title', 'فرص التدريب')

@section('content')
<div class="toolbar"><a href="{{ route('company.opportunities.create') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'plus'])فرصة جديدة</a></div>
<section class="card">
  <table class="table">
    <thead><tr><th>الفرصة</th><th>التخصص</th><th>المقاعد</th><th>المتقدمون</th><th>آخر موعد</th><th>الحالة</th><th></th></tr></thead>
    <tbody>
      @forelse ($ops as $op)
        <tr>
          <td><b>{{ $op->title }}</b></td><td>{{ $op->major }}</td><td>{{ $op->accepted_count }} / {{ $op->seats }}</td>
          <td>{{ $op->applications_count }}</td><td>{{ $op->deadline->format('Y-m-d') }}</td>
          <td>@include('partials.status', ['s' => $op->is_open ? 'active' : 'withdrawn', 'label' => $op->is_open ? 'مفتوحة' : 'مغلقة'])</td>
          <td class="actions"><a href="{{ route('company.opportunities.edit', $op) }}" class="link">تعديل</a>
            <form method="POST" action="{{ route('company.opportunities.destroy', $op) }}" data-confirm="حذف الفرصة؟">@csrf @method('DELETE')<button class="link danger">حذف</button></form></td>
        </tr>
      @empty
        <tr><td colspan="7" class="empty">ما نشرت أي فرصة بعد.</td></tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection
