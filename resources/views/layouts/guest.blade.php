<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'الرئيسية') | منصة التدريب الميداني</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest @yield('body-class')">
  <header class="topnav">
    <div class="wrap topnav-in">
      @include('partials.logo')
      <nav class="topnav-links">
        <a href="{{ route('home') }}#how">كيف تعمل المنصة</a>
        <a href="{{ route('home') }}#opps">أحدث الفرص</a>
        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-primary sm">لوحتي</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-ghost sm">تسجيل الدخول</a>
          <a href="{{ route('register', 'student') }}" class="btn btn-primary sm">حساب طالب جديد</a>
        @endauth
      </nav>
    </div>
  </header>
  <main>@yield('content')</main>
  <footer class="foot">
    <div class="wrap foot-in">
      @include('partials.logo', ['variant' => 'light'])
      <p>منصة لربط طلبة الكلية بالشركات والمشرفين خلال فترة التدريب الميداني.</p>
      <small>مشروع طلابي · © {{ date('Y') }}</small>
    </div>
  </footer>
  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
