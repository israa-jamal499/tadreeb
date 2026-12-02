@if (session('success'))<div class="alert ok">@include('partials.icon', ['name' => 'check']){{ session('success') }}</div>@endif
@if (session('error'))<div class="alert bad">@include('partials.icon', ['name' => 'alert']){{ session('error') }}</div>@endif
@if ($errors->any())<div class="alert bad">@include('partials.icon', ['name' => 'alert'])<div>@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
