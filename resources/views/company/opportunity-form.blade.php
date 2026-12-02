@extends('layouts.app')
@section('title', $op->exists ? 'تعديل الفرصة' : 'فرصة تدريب جديدة')

@section('content')
<form method="POST" action="{{ $op->exists ? route('company.opportunities.update', $op) : route('company.opportunities.store') }}" class="card form grid2 narrow">
  @csrf
  @if ($op->exists) @method('PUT') @endif
  <label class="field full"><span>عنوان الفرصة</span><input name="title" value="{{ old('title', $op->title) }}" required placeholder="مثال: متدرب تطوير ويب"></label>
  <label class="field full"><span>الوصف والمهام</span><textarea name="description" rows="5" required>{{ old('description', $op->description) }}</textarea></label>
  <label class="field"><span>التخصص المطلوب</span><select name="major" required>@foreach ($majors as $m)<option @selected(old('major', $op->major) === $m)>{{ $m }}</option>@endforeach</select></label>
  <label class="field"><span>عدد المقاعد</span><input type="number" name="seats" min="1" max="50" value="{{ old('seats', $op->seats) }}" required></label>
  <label class="field"><span>الساعات المطلوبة</span><input type="number" name="hours_required" min="40" max="600" value="{{ old('hours_required', $op->hours_required) }}" required></label>
  <label class="field"><span>تاريخ بدء التدريب</span><input type="date" name="start_date" value="{{ old('start_date', optional($op->start_date)->format('Y-m-d')) }}" required></label>
  <label class="field"><span>آخر موعد للتقديم</span><input type="date" name="deadline" value="{{ old('deadline', optional($op->deadline)->format('Y-m-d')) }}" required></label>
  <label class="switch field"><input type="checkbox" name="is_open" value="1" @checked(old('is_open', $op->is_open))><span></span>الفرصة مفتوحة للتقديم</label>
  <div class="full form-actions"><button class="btn btn-primary">حفظ ونشر</button><a href="{{ route('company.opportunities.index') }}" class="btn btn-ghost">إلغاء</a></div>
</form>
@endsection
