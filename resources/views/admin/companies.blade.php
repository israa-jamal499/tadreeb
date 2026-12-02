@extends('layouts.app')
@section('title', 'الشركات')

@section('content')
<div class="chips">
  @foreach (['' => 'الكل', 'pending' => 'بانتظار الاعتماد', 'approved' => 'معتمدة', 'rejected' => 'مرفوضة'] as $k => $v)
    <a href="{{ $k ? '?status=' . $k : route('admin.companies') }}" @class(['chip', 'on' => request('status', '') === $k])>{{ $v }}</a>
  @endforeach
</div>
<section class="card">
  <table class="table">
    <thead><tr><th>الشركة</th><th>المجال</th><th>المدينة</th><th>المشرف الميداني</th><th>الفرص</th><th>المتدربين</th><th>الحالة</th><th></th></tr></thead>
    <tbody>
      @forelse ($companies as $c)
        <tr>
          <td><b>{{ $c->name }}</b><br><small class="muted" dir="ltr">{{ $c->user->email }}</small></td>
          <td>{{ $c->field }}</td><td>{{ $c->city }}</td><td>{{ $c->contact_person }}</td>
          <td>{{ $c->opportunities_count }}</td><td>{{ $c->trainings_count }}</td>
          <td>@include('partials.status', ['s' => $c->status === 'approved' ? 'approved' : $c->status, 'label' => \App\Models\Company::STATUSES[$c->status]])</td>
          <td class="actions">
            @if ($c->status !== 'approved')<form method="POST" action="{{ route('admin.companies.decide', [$c, 'approve']) }}">@csrf<button class="link">اعتماد</button></form>@endif
            @if ($c->status !== 'rejected')<form method="POST" action="{{ route('admin.companies.decide', [$c, 'reject']) }}" data-confirm="رفض الشركة؟">@csrf<button class="link danger">رفض</button></form>@endif
            <a href="{{ route('messages.show', $c->user) }}" class="link">مراسلة</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">ما في شركات.</td></tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection
