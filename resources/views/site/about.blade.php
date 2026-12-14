@extends('layouts.site', ['page' => 'about', 'title' => 'About Us'])

@section('content')
<x-phero page="about" crumb="About" />

<section class="intro">
  <div class="wrap intro__in">
    <div class="intro__num"><span>AACC</span><small>{{ setting('company_name') }}@if ($cr = setting('cr_number'))<br>C.R. No. {{ $cr }}@endif</small></div>
    <div class="intro__b"><x-kicker>Company introduction</x-kicker><h2 class="h2">Manpower supply at the core. <span>Construction across every discipline.</span></h2><p class="lead">{{ setting('intro') }}</p><p>{{ setting('intro_2') }}</p></div>
  </div>
</section>
<section class="caps">
  <div class="caps__row"><figure><img src="{{ asset('assets/img/grinding.jpg') }}" alt="" loading="lazy"></figure>
    <div class="caps__b"><x-kicker>Background</x-kicker><h2 class="h2">Organised for simultaneous projects.</h2><p>{{ setting('intro_3') }}</p><p>{{ setting('intro_4') }}</p></div></div>
</section>
<x-mission image="assets/img/pipes-lowangle.jpg" plain />
<section class="exp">
  <div class="wrap exp__in"><div><x-kicker>Business capabilities</x-kicker><h2 class="h2">Fields of expertise</h2></div>
    <ol class="exp__l">@foreach (lines(setting('expertise')) as $i => $e)<li><span>{{ sprintf('%02d', $i + 1) }}</span>{{ $e }}</li>@endforeach</ol></div>
</section>
<section class="mp">
  <div class="wrap mp__in mp__in--about">
    <div class="mp__l"><x-kicker light>Workforce</x-kicker><h2 class="h2">From managers<br>to helpers.</h2><p>Managers, engineers and staff for tendering and project management; supervisors, foremen, skilled workers and labourers for execution.</p><a class="btn" href="{{ route('manpower') }}">Manpower categories {{ icon('arrow') }}</a></div>
    <ul class="wf">@foreach ($groups as $g)<li><span>{{ sprintf('%02d', $g->roles_count) }}</span><b>{{ $g->title }}</b></li>@endforeach</ul>
  </div>
</section>
<section class="why">
  <div class="wrap"><div class="why__h"><x-kicker>Quality &amp; safety commitment</x-kicker><h2 class="h2">Quality monitored. Safety staffed.</h2></div>
    <div class="why__g why__g--3">
      <div class="wy"><span class="wy__n">QA</span><h3>QA/QC department</h3><p>Quality control systems manned and monitored by our QA/QC department according to client specifications.</p></div>
      <div class="wy"><span class="wy__n">HS</span><h3>Safety professionals</h3><p>Safety managers, supervisors, officers and trainers — Aramco Approved and Non-Aramco — with work permit receivers.</p></div>
      <div class="wy"><span class="wy__n">GS</span><h3>Global standards</h3><p>Continual improvement of service quality by fulfilling the stringent requirements set by global standards.</p></div>
    </div></div>
</section>
<x-cta />
@endsection
