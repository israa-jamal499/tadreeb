@extends('layouts.guest')
@section('title', 'الرئيسية')

@section('content')
<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-text">

      <h1 class="rise" style="--d:.25s">تدريبك الميداني<br><span>من أول فرصة لآخر علامة</span></h1>
      <p class="rise" style="--d:.4s">منصة وحدة بتجمع الطالب والشركة والمشرف الأكاديمي ومنسق التدريب: تقديم على الفرص، تسجيل الساعات، تقارير أسبوعية، وتقييم نهائي، وكله بمكان واحد.</p>
      <div class="hero-btns rise" style="--d:.55s">
        <a href="{{ route('register', 'student') }}" class="btn btn-primary lg">أنا طالب</a>
        <a href="{{ route('register', 'company') }}" class="btn btn-ghost lg">أنا شركة</a>
      </div>
    </div>
    <div class="hero-art rise" style="--d:.3s">
      <div class="float-card c1">@include('partials.icon', ['name' => 'briefcase'])<div><b>متدرب تطوير ويب</b><small>شركة الأفق للبرمجيات</small></div></div>
      <div class="float-card c2"><span class="ring" style="--p:72"></span><div><b>86 من 120 ساعة</b><small>تقدّم التدريب</small></div></div>
      <div class="float-card c3">@include('partials.icon', ['name' => 'check'])<div><b>تم تقييم تقرير الأسبوع 2</b><small>9 من 10</small></div></div>
      <div class="hero-circle"></div>
    </div>
  </div>
</section>

<section class="wrap stats-strip">
  @foreach ([['companies', 'شركة شريكة', 'building'], ['opportunities', 'فرصة تدريب', 'briefcase'], ['students', 'طالب مسجّل', 'users'], ['trainings', 'تدريب منجز وجارٍ', 'cap']] as [$k, $l, $ic])
    <div class="stat-box reveal">@include('partials.icon', ['name' => $ic])<b data-count="{{ $stats[$k] }}">0</b><span>{{ $l }}</span></div>
  @endforeach
</section>

<section class="wrap sec" id="how">
  <div class="block-head reveal"><span class="kicker">كيف تعمل المنصة</span><h2>أربعة أطراف، مسار واحد واضح</h2></div>
  <div class="roles">
    @foreach ([
      ['cap', 'الطالب', 'يتصفح الفرص حسب تخصصه ويقدّم عليها، يسجل ساعاته اليومية، ويرفع تقاريره الأسبوعية.'],
      ['building', 'الشركة', 'تنشر فرص التدريب، تختار المتدربين، تؤكد ساعات الحضور، وتضع تقييمها النهائي.'],
      ['user', 'المشرف الأكاديمي', 'يتابع طلابه، يقيّم التقارير الأسبوعية، ويضع العلامة النهائية للتدريب.'],
      ['chart', 'منسق التدريب', 'يعتمد الشركات، يوزّع الطلاب على المشرفين، ويتابع الإحصائيات بشكل لحظي.'],
    ] as $i => [$ic, $t, $d])
      <div class="role-card reveal" style="--i:{{ $i }}"><span class="role-ic">@include('partials.icon', ['name' => $ic])</span><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
    @endforeach
  </div>
  <ol class="steps reveal">
    <li><b>1</b>التسجيل</li><li><b>2</b>التقديم على فرصة</li><li><b>3</b>القبول وتعيين المشرف</li><li><b>4</b>الحضور والتقارير</li><li><b>5</b>التقييم النهائي</li>
  </ol>
</section>

<section class="sec soft" id="opps">
  <div class="wrap">
    <div class="block-head reveal"><span class="kicker">أحدث الفرص</span><h2>فرص تدريب متاحة الآن</h2></div>
    <div class="opp-grid">
      @forelse ($latest as $op)
        @include('partials.opp-card', ['op' => $op, 'link' => auth()->check() && auth()->user()->role === 'student' ? route('student.opportunities.show', $op) : route('login')])
      @empty
        <p class="empty">لا توجد فرص منشورة حاليًا.</p>
      @endforelse
    </div>
  </div>
</section>

<section class="wrap sec">
  <div class="cta reveal">
    <div><h2>شركتك بتدوّر على متدربين شاطرين؟</h2><p>سجّل شركتك، وبعد اعتمادها من منسق التدريب بتقدر تنشر فرصك مباشرة.</p></div>
    <a href="{{ route('register', 'company') }}" class="btn btn-light lg">سجّل شركتك</a>
  </div>
</section>
@endsection
