{{-- ضعي شعار الكلية الرسمي في public/images/logo.png (بعد أخذ إذن الكلية) وسيظهر تلقائيًا --}}
<a href="{{ route('home') }}" class="brand {{ $variant ?? '' }}">
  @if (file_exists(public_path('images/logo.png')))
    <img src="{{ asset('images/logo.png') }}" alt="شعار الكلية" class="brand-img">
  @else
    <span class="brand-mark"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="4" y="16" width="40" height="26" rx="6" fill="currentColor" opacity=".18"/><path d="M24 6L4 15l20 9 20-9z" fill="currentColor"/><path d="M12 19v8c6 4.5 18 4.5 24 0v-8" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="41" cy="17" r="4" fill="var(--green)"/></svg></span>
  @endif
  <span class="brand-text"></span>
</a>
