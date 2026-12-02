@extends('layouts.app')
@section('title', 'الإشعارات')

@section('content')
<div class="toolbar"><form method="POST" action="{{ route('notices.readAll') }}">@csrf<button class="btn btn-ghost sm">تحديد الكل كمقروء</button></form></div>
<section class="card">
  @forelse ($notices as $n)
    <a href="{{ route('notices.open', $n) }}" @class(['notice', 'unread' => !$n->read_at])>
      <span class="n-dot"></span>
      <div class="grow"><b>{{ $n->title }}</b>@if ($n->body)<small>{{ $n->body }}</small>@endif</div>
      <small class="muted">{{ $n->created_at->diffForHumans() }}</small>
    </a>
  @empty
    <p class="empty">ما في إشعارات.</p>
  @endforelse
</section>
{{ $notices->links('partials.pagination') }}
@endsection
