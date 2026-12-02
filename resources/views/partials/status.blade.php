@php
$map = ['pending' => 'amber', 'accepted' => 'green', 'approved' => 'green', 'rejected' => 'red', 'withdrawn' => 'gray', 'active' => 'blue', 'completed' => 'green'];
$labels = ['pending' => 'قيد المراجعة', 'accepted' => 'مقبول', 'approved' => 'مؤكد', 'rejected' => 'مرفوض', 'withdrawn' => 'منسحب', 'active' => 'جارٍ', 'completed' => 'مكتمل'];
@endphp
<span class="badge {{ $map[$s] ?? 'gray' }}">{{ $label ?? ($labels[$s] ?? $s) }}</span>
