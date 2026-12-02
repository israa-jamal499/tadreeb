@extends('layouts.app')
@section('title', 'طلباتي')

@section('content')
<section class="card">
  <table class="table">
    <thead><tr><th>الفرصة</th><th>الشركة</th><th>تاريخ التقديم</th><th>الحالة</th><th></th></tr></thead>
    <tbody>
      @forelse ($applications as $a)
        <tr>
          <td><a href="{{ route('student.opportunities.show', $a->opportunity) }}"><b>{{ $a->opportunity->title }}</b></a></td>
          <td>{{ $a->opportunity->company->name }}</td>
          <td>{{ $a->created_at->format('Y-m-d') }}</td>
          <td>@include('partials.status', ['s' => $a->status])</td>
          <td>@if ($a->status === 'pending')<form method="POST" action="{{ route('student.applications.withdraw', $a) }}" data-confirm="متأكد بدك تسحب الطلب؟">@csrf<button class="link danger">سحب</button></form>@endif</td>
        </tr>
      @empty
        <tr><td colspan="5" class="empty">ما قدّمت على أي فرصة بعد. <a href="{{ route('student.opportunities') }}">تصفّح الفرص</a></td></tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection
