@extends('layouts.app')
@section('title', 'بيانات الشركة')

@section('content')
<form method="POST" action="{{ route('company.profile.update') }}" class="card form grid2 narrow">
  @csrf @method('PUT')
  <div class="full">حالة الحساب: @include('partials.status', ['s' => $company->status === 'approved' ? 'approved' : $company->status, 'label' => \App\Models\Company::STATUSES[$company->status]])</div>
  <label class="field"><span>اسم الشركة</span><input name="name" value="{{ old('name', $company->name) }}" required></label>
  <label class="field"><span>مجال العمل</span><input name="field" value="{{ old('field', $company->field) }}" required></label>
  <label class="field"><span>المدينة</span><input name="city" value="{{ old('city', $company->city) }}" required></label>
  <label class="field"><span>المشرف الميداني</span><input name="contact_person" value="{{ old('contact_person', $company->contact_person) }}" required></label>
  <label class="field full"><span>نبذة عن الشركة</span><textarea name="description" rows="4">{{ old('description', $company->description) }}</textarea></label>
  <button class="btn btn-primary">حفظ</button>
</form>
@endsection
