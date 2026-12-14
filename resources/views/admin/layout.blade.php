@php
  $menu = [
    ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
    ['—', 'Website content'],
    ['Homepage slides', 'admin.slides.index', 'admin.slides.*'],
    ['Page banners', 'admin.heroes.index', 'admin.heroes.*'],
    ['Services', 'admin.services.index', 'admin.services.*'],
    ['Manpower', 'admin.manpower.index', 'admin.manpower.*'],
    ['Client logos', 'admin.clients.index', 'admin.clients.*'],
    ['Why choose AACC', 'admin.features.index', 'admin.features.*'],
    ['Page text', 'admin.content', 'admin.content'],
    ['—', 'Company'],
    ['Logo & branding', 'admin.branding', 'admin.branding'],
    ['Contact details', 'admin.company', 'admin.company'],
    ['Inquiries', 'admin.inquiries.index', 'admin.inquiries.*'],
  ];
  $unread = \App\Models\Inquiry::whereNull('read_at')->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $pageTitle ?? 'Admin' }} · {{ brand('name') }} Admin</title>
<link rel="icon" href="{{ brand('favicon') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/admin.css') }}?v={{ filemtime(public_path('assets/admin.css')) }}">
</head>
<body class="adm">
<aside class="side" id="side">
  <a class="side__brand" href="{{ route('admin.dashboard') }}"><img src="{{ brand('logo') }}" alt="" width="40" height="40"><span><b>{{ brand('name') }}</b>Website admin</span></a>
  <nav class="side__nav">
    @foreach ($menu as $m)
      @if ($m[0] === '—')<div class="side__h">{{ $m[1] }}</div>
      @else<a href="{{ route($m[1]) }}" @class(['is-active' => request()->routeIs($m[2])])>{{ $m[0] }}@if ($m[1] === 'admin.inquiries.index' && $unread)<span class="pill">{{ $unread }}</span>@endif</a>@endif
    @endforeach
  </nav>
  <div class="side__foot">
    <a href="{{ route('home') }}" target="_blank" rel="noopener">View website ↗</a>
    <a href="{{ route('admin.account') }}">My account</a>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sign out</button></form>
  </div>
</aside>
<div class="main">
  <header class="top"><button class="top__menu" type="button" onclick="document.body.classList.toggle('side-open')" aria-label="Menu">☰</button><div class="top__t">@yield('crumbs')<h1>{{ $pageTitle ?? '' }}</h1></div><div class="top__a">@yield('actions')</div></header>
  @if (session('ok'))<div class="flash flash--ok" role="status">{{ session('ok') }}</div>@endif
  @if ($errors->any())<div class="flash flash--err" role="alert">Please correct the fields marked in red below.</div>@endif
  <div class="content">@yield('content')</div>
</div>
<script src="{{ asset('assets/admin.js') }}?v={{ filemtime(public_path('assets/admin.js')) }}"></script>
</body>
</html>
