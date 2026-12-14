@php
    $nav = [['about', 'About'], ['services', 'Services'], ['manpower', 'Manpower & Equipment'], ['clients', 'Clients']];
    $company = setting('company_name', 'Al Amari General Contracting Co. L.L.C');
    [$brandName, $brandSub] = [brand('name'), brand('sub')];
@endphp
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ isset($title) ? $title.' | '.$brandName : $brandName.' | '.setting('tagline', 'General Contracting') }}</title>
<meta name="description" content="{{ $description ?? $brandName.' — '.$company.'. General contracting, industrial construction, manpower and equipment services in the '.setting('country', 'Kingdom of Saudi Arabia').'.' }}">
<link rel="icon" href="{{ brand('favicon') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/site.css') }}?v={{ filemtime(public_path('assets/site.css')) }}">
</head>
<body class="c3 p-{{ $page ?? 'page' }}">
<a class="skip" href="#main">Skip to content</a>
<header class="hdr hdr--over" data-header>
  <div class="wrap hdr__in">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $brandName }} home"><img src="{{ brand('logo') }}" alt="{{ $brandName }} logo" width="58" height="58"><span><b>{{ $brandName }}</b>@if ($brandSub !== '' && $brandSub !== '-')<small>{{ $brandSub }}</small>@endif</span></a>
    <nav class="nav" aria-label="Primary">
      @foreach ($nav as [$r, $t])
        <a href="{{ route($r) }}" @class(['is-active' => request()->routeIs($r, $r === 'services' ? 'service' : $r)])>{{ $t }}</a>
      @endforeach
    </nav>
    <a class="btn btn--o" href="{{ route('contact') }}">Contact us</a>
    <button class="burger" data-menu-toggle aria-expanded="false" aria-controls="mmenu" aria-label="Menu"><i></i><i></i></button>
  </div>
</header>
<div class="mmenu" id="mmenu" data-menu>
  <div class="wrap mmenu__top"><a class="brand" href="{{ route('home') }}" aria-label="{{ $brandName }} home"><img src="{{ brand('logo') }}" alt="{{ $brandName }} logo" width="58" height="58"><span><b>{{ $brandName }}</b>@if ($brandSub !== '' && $brandSub !== '-')<small>{{ $brandSub }}</small>@endif</span></a><button class="burger is-x" data-menu-toggle aria-label="Close menu"><i></i><i></i></button></div>
  <nav class="wrap mmenu__nav" aria-label="Mobile">
    @foreach ([['home', 'Home'], ...$nav, ['contact', 'Contact']] as $i => [$r, $t])
      <a href="{{ route($r) }}"><span>{{ sprintf('%02d', $i + 1) }}</span>{{ $t }}</a>
    @endforeach
  </nav>
  <div class="wrap mmenu__foot"><a class="btn" href="{{ route('contact') }}">Start a project {{ icon('arrow') }}</a><span>{{ $company }}</span></div>
</div>

<main id="main">
@yield('content')
</main>

<footer class="ftr">
  <div class="ftr__big wrap"><span>Manpower.</span><span>Equipment.</span><span class="g">Execution.</span></div>
  <div class="wrap ftr__grid">
    <div class="ftr__brand"><img src="{{ brand('logo') }}" alt="{{ $brandName }} logo" width="72" height="72"><p><b>{{ $company }}</b><br>{{ setting('tagline') }}</p></div>
    <div><h4>Navigate</h4><ul>@foreach ([['home', 'Home'], ...$nav, ['contact', 'Contact']] as [$r, $t])<li><a href="{{ route($r) }}">{{ $t }}</a></li>@endforeach</ul></div>
    <div class="ftr__svc"><h4>Services</h4><ul>@foreach ($footerServices as $s)<li><a href="{{ route('service', $s) }}">{{ $s->title }}</a></li>@endforeach</ul></div>
    <div><h4>Contact</h4>
      <ul>
        @if ($a = setting('address'))<li>{!! nl2br(e($a)) !!}</li>@endif
        @if ($p = setting('phone'))<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $p) }}">{{ $p }}</a></li>@endif
        @if ($m = setting('email'))<li><a href="mailto:{{ $m }}">{{ $m }}</a></li>@endif
      </ul>
      <a class="btn btn--sm" href="{{ route('contact') }}">Send an enquiry {{ icon('arrow') }}</a></div>
  </div>
  <div class="wrap ftr__base"><span>© {{ date('Y') }} {{ $brandName }}. All rights reserved.</span>@if ($cr = setting('cr_number'))<span>C.R. No. {{ $cr }} — {{ setting('country') }}</span>@endif</div>
</footer>
<script src="{{ asset('assets/site.js') }}?v={{ filemtime(public_path('assets/site.js')) }}"></script>
</body>
</html>
