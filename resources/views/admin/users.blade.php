@extends('layouts.app')
@section('title', 'المستخدمون')

@section('content')
<div class="grid-main">
  <section class="card">
    <form class="filters flat" method="GET">
      <label class="search">@include('partials.icon', ['name' => 'search'])<input name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو الرقم"></label>
      <select name="role" onchange="this.form.submit()"><option value="">كل الأدوار</option>@foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select>
    </form>
    <table class="table">
      <thead><tr><th>الاسم</th><th>الدور</th><th>الرقم</th><th>التخصص</th><th>البريد</th></tr></thead>
      <tbody>
        @foreach ($users as $u)
          <tr><td><b>{{ $u->name }}</b></td><td><span class="badge blue">{{ $u->roleName() }}</span></td><td dir="ltr">{{ $u->university_id ?? '—' }}</td><td>{{ $u->major ?? '—' }}</td><td dir="ltr"><small>{{ $u->email }}</small></td></tr>
        @endforeach
      </tbody>
    </table>
    {{ $users->links('partials.pagination') }}
  </section>
  <section class="card">
    <h3>إضافة مشرف أكاديمي</h3>
    <form method="POST" action="{{ route('admin.users.store') }}" class="form">
      @csrf
      <label class="field"><span>الاسم</span><input name="name" value="{{ old('name') }}" required></label>
      <label class="field"><span>البريد</span><input type="email" name="email" value="{{ old('email') }}" required dir="ltr"></label>
      <label class="field"><span>الرقم الوظيفي</span><input name="university_id" value="{{ old('university_id') }}" required dir="ltr"></label>
      <label class="field"><span>القسم</span><select name="major" required>@foreach ($majors as $m)<option @selected(old('major') === $m)>{{ $m }}</option>@endforeach</select></label>
      <label class="field"><span>كلمة مرور مؤقتة</span><input name="password" required dir="ltr"></label>
      <button class="btn btn-primary block">إضافة</button>
    </form>
  </section>
</div>
@endsection
