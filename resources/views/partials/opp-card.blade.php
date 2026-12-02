<a href="{{ $link }}" class="opp reveal">
  <div class="opp-top">
    <span class="co-logo">{{ mb_substr($op->company->name, 0, 1) }}</span>
    <div><h3>{{ $op->title }}</h3><small>{{ $op->company->name }} · {{ $op->company->city }}</small></div>
  </div>
  <p>{{ \Illuminate\Support\Str::limit($op->description, 110) }}</p>
  <div class="opp-meta">
    <span class="tag">{{ $op->major }}</span>
    <span>@include('partials.icon', ['name' => 'clock']){{ $op->hours_required }} ساعة</span>
    <span>@include('partials.icon', ['name' => 'users']){{ $op->seats }} مقاعد</span>
  </div>
  <div class="opp-foot"><span>آخر موعد: {{ $op->deadline->format('Y-m-d') }}</span><span class="go">التفاصيل ←</span></div>
</a>
