<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | م</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="panel">
  @php
    $u = auth()->user();
    $menus = [
      'student' => [['student.dashboard', 'home', 'الرئيسية'], ['student.opportunities', 'search', 'فرص التدريب'], ['student.applications', 'inbox', 'طلباتي'], ['student.training', 'briefcase', 'تدريبي']],
      'company' => [['company.dashboard', 'home', 'الرئيسية'], ['company.opportunities.index', 'briefcase', 'فرص التدريب'], ['company.applicants', 'inbox', 'المتقدمون'], ['company.trainees', 'users', 'المتدربون'], ['company.profile', 'building', 'بيانات الشركة']],
      'supervisor' => [['supervisor.dashboard', 'users', 'طلابي']],
      'admin' => [['admin.dashboard', 'chart', 'لوحة المتابعة'], ['admin.companies', 'building', 'الشركات'], ['admin.trainings', 'briefcase', 'التدريبات'], ['admin.users', 'users', 'المستخدمون']],
    ][$u->role];
  @endphp

  <aside class="side" id="side">
    @include('partials.logo', ['variant' => 'light'])
    <nav class="side-nav">
      @foreach ($menus as [$r, $ic, $label])
        <a href="{{ route($r) }}" @class(['on' => request()->routeIs(str_replace('.index', '', $r) . '*')])>@include('partials.icon', ['name' => $ic]){{ $label }}</a>
      @endforeach
      <a href="{{ route('messages.index') }}" @class(['on' => request()->routeIs('messages.*')])>@include('partials.icon', ['name' => 'chat'])الرسائل @if ($unreadMessages)<span class="pill">{{ $unreadMessages }}</span>@endif</a>
    </nav>
    <div class="side-user">
      <span class="avatar">{{ $u->initials() }}</span>
      <div><b>{{ $u->name }}</b><small>{{ $u->roleName() }}</small></div>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-btn" title="تسجيل الخروج">@include('partials.icon', ['name' => 'logout'])</button></form>
    </div>
  </aside>
  <div class="side-backdrop" onclick="document.body.classList.remove('side-open')"></div>

  <div class="main">
    <header class="topbar">
      <button class="icon-btn burger" onclick="document.body.classList.toggle('side-open')" aria-label="القائمة">@include('partials.icon', ['name' => 'menu'])</button>
      <div class="crumbs"><h1>@yield('title')</h1>@hasSection('subtitle')<small>@yield('subtitle')</small>@endif</div>
      <div class="top-actions">
        <a href="{{ route('messages.index') }}" class="icon-btn" title="الرسائل">@include('partials.icon', ['name' => 'chat'])@if ($unreadMessages)<i class="dot">{{ $unreadMessages }}</i>@endif</a>
        <a href="{{ route('notices.index') }}" class="icon-btn" title="الإشعارات">@include('partials.icon', ['name' => 'bell'])@if ($unreadNotices)<i class="dot">{{ $unreadNotices }}</i>@endif</a>
      </div>
    </header>
    <div class="content">
      @include('partials.flash')
      @yield('content')
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
