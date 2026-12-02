@extends('layouts.app')
@section('title', 'الرسائل')

@section('content')
<div @class(['chat', 'has-active' => $active])>
  <aside class="chat-list card">
    @forelse ($contacts as $c)
      <a href="{{ route('messages.show', $c) }}" @class(['chat-contact', 'on' => $active && $active->id === $c->id])>
        <span class="avatar">{{ $c->initials() }}</span>
        <div class="grow"><b>{{ $c->name }}</b><small>{{ $c->last ? \Illuminate\Support\Str::limit($c->last->body, 40) : $c->roleName() }}</small></div>
        @if ($c->unread)<span class="pill">{{ $c->unread }}</span>@endif
      </a>
    @empty
      <p class="empty">ما في جهات اتصال بعد.</p>
    @endforelse
  </aside>
  <section class="chat-box card">
    @if ($active)
      <div class="chat-head"><a href="{{ route('messages.index') }}" class="icon-btn back">→</a><span class="avatar">{{ $active->initials() }}</span><div><b>{{ $active->name }}</b><small class="muted">{{ $active->roleName() }}</small></div></div>
      <div class="chat-thread" id="thread">
        @forelse ($thread as $m)
          <div @class(['bubble', 'me' => $m->sender_id === auth()->id()])><p>{{ $m->body }}</p><small>{{ $m->created_at->format('Y-m-d H:i') }}</small></div>
        @empty
          <p class="empty">ابدأ المحادثة 👋</p>
        @endforelse
      </div>
      <form method="POST" action="{{ route('messages.store', $active) }}" class="chat-form">
        @csrf
        <textarea name="body" rows="1" placeholder="اكتب رسالة…" required maxlength="2000"></textarea>
        <button class="btn btn-primary">@include('partials.icon', ['name' => 'send'])</button>
      </form>
    @else
      <div class="empty-hero">@include('partials.icon', ['name' => 'chat', 'class' => 'big-ic'])<h3>اختار محادثة</h3><p class="muted">بتقدر تراسل المشرف والشركة ومنسق التدريب.</p></div>
    @endif
  </section>
</div>
@endsection
