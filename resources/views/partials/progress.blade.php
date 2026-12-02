@php($pct = $t->progress())
<div class="progress" title="{{ $pct }}%">
  <div class="progress-bar" style="--w: {{ $pct }}%"></div>
</div>
<small class="muted">{{ rtrim(rtrim(number_format($t->approvedHours(), 1), '0'), '.') }} من {{ $t->hours_required }} ساعة مؤكدة · {{ $pct }}%</small>
