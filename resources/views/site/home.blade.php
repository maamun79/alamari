@extends('layouts.site', ['page' => 'home'])

@section('content')
@php $disc = ['Civil', 'Mechanical', 'Electrical & Instr.', 'Piping & Welding', 'Steel Structure', 'HVAC']; $n = $slides->count(); @endphp
@if ($n)
<section class="hero" data-carousel aria-roledescription="carousel" aria-label="AACC highlights">
  <div class="hero__media">
    @foreach ($slides as $i => $s)
      <img @class(['hero__bg', 'is-active' => $i === 0]) data-slide-bg src="{{ media($s->image) }}" alt="" style="object-position:{{ $s->image_position }}" @if ($i) loading="lazy" @endif>
    @endforeach
  </div>
  <div class="hero__shade"></div>
  <div class="wrap hero__in">
    <div class="hero__l" aria-live="off" data-live>
      @foreach ($slides as $i => $s)
        <div @class(['hero__s', 'is-active' => $i === 0]) id="hero-s{{ $i + 1 }}" role="tabpanel" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $n }}: {{ $s->tab_title }}" data-slide>
          @if ($s->kicker)<x-kicker light>{{ $s->kicker }}</x-kicker>@endif
          <{{ $i ? 'h2' : 'h1' }} class="hero__h">{!! implode('<br>', array_map('e', lines($s->title))) !!}@if ($s->title_outline)<br><span>{{ $s->title_outline }}</span>@endif</{{ $i ? 'h2' : 'h1' }}>
          @if ($s->text)<p>{{ $s->text }}</p>@endif
          <div class="btns">
            @if ($s->button_label && $s->button_url)<a class="btn" href="{{ url($s->button_url) }}">{{ $s->button_label }} {{ icon('arrow') }}</a>@endif
            <a class="btn btn--o" href="{{ route('contact') }}">Contact us</a>
          </div>
        </div>
      @endforeach
    </div>
    <ol class="hero__disc">@foreach ($disc as $k => $d)<li><span>{{ sprintf('%02d', $k + 1) }}</span>{{ $d }}</li>@endforeach</ol>
  </div>
  <div class="hero__bar"><div class="wrap hero__tabs" role="tablist" aria-label="Choose a slide" style="--n:{{ $n }}">
    @foreach ($slides as $i => $s)
      <button type="button" role="tab" id="hero-t{{ $i + 1 }}" aria-controls="hero-s{{ $i + 1 }}" aria-selected="{{ $i ? 'false' : 'true' }}" tabindex="{{ $i ? -1 : 0 }}" @class(['is-active' => $i === 0]) data-goto="{{ $i }}"><span>{{ chr(65 + $i) }}</span><b>{{ $s->tab_title }}</b>@if ($s->tab_text)<small>{{ $s->tab_text }}</small>@endif<i class="hero__prog"></i></button>
    @endforeach
    @if ($n > 1)
    <div class="hero__ctl"><button type="button" data-prev aria-label="Previous slide">{{ icon('arrow') }}</button><span class="hero__cnt"><b data-cur>01</b> / {{ sprintf('%02d', $n) }}</span><button type="button" data-next aria-label="Next slide">{{ icon('arrow') }}</button><button type="button" class="hero__pp" data-pause aria-label="Pause slideshow"><i></i><i></i></button></div>
    @endif
  </div></div>
</section>
@endif

<section class="intro">
  <div class="wrap intro__in">
    <div class="intro__num"><span>{{ $roleCount }}</span><small>manpower categories<br>across {{ $groups->count() }} workforce groups</small></div>
    <div class="intro__b"><x-kicker>Who we are</x-kicker><h2 class="h2">One contractor. Every discipline. <span>The right people on site.</span></h2>
      <p class="lead">{{ setting('intro') }}</p><p>{{ setting('intro_2') }}</p><a class="tlink" href="{{ route('about') }}">About AACC {{ icon('arrow') }}</a></div>
  </div>
</section>

<section class="svc">
  <div class="wrap svc__h"><div><x-kicker light>Services</x-kicker><h2 class="h2">What we deliver</h2></div><div class="svc__r"><p>Our service lines, from civil works to cladding and interiors.</p><a class="tlink tlink--lt" href="{{ route('services') }}">All services {{ icon('arrow') }}</a></div></div>
  <div class="rail">@foreach ($services as $i => $s)<x-rail-card :service="$s" :n="$i + 1" />@endforeach</div>
</section>

<section class="caps">
  <div class="caps__row">
    <figure><img src="{{ asset('assets/img/crane-steel.jpg') }}" alt="Steel structure erection" loading="lazy"></figure>
    <div class="caps__b"><x-kicker>Core capabilities</x-kicker><h2 class="h2">Structure. Piping. Power.</h2>
      <p>Steel structure, piping and welding, electrical &amp; instrument works and electro-mechanical installation — executed by experienced supervisors, foremen and skilled trades.</p>
      <ul class="caps__l"><li>{{ dicon('steel-structure') }}Steel structure erection &amp; rigging</li><li>{{ dicon('piping-welding') }}Welding 3G / 4G — CS, SS, Inconel, P91</li><li>{{ dicon('electrical-instrumentation') }}Cable laying, termination &amp; commissioning</li><li>{{ dicon('hvac') }}HVAC duct installation &amp; insulation</li></ul></div>
  </div>
  <div class="caps__row caps__row--rev">
    <figure><img src="{{ asset('assets/img/civil-foundation.jpg') }}" alt="Concrete foundation works" loading="lazy"></figure>
    <div class="caps__b"><x-kicker>Management, quality, safety</x-kicker><h2 class="h2">Controlled from tender to handover.</h2>
      <p>{{ setting('intro_3') }}</p>
      <ul class="caps__l"><li>{{ dicon('general-contracting') }}Tender preparation &amp; project management</li><li>{{ dicon('industrial-maintenance') }}QA/QC to client specifications</li><li>{{ dicon('manpower-supply') }}Safety staff — Aramco Approved &amp; Non-Aramco</li></ul></div>
  </div>
</section>

<section class="mp">
  <div class="wrap mp__in">
    <div class="mp__l"><x-kicker light>Manpower &amp; equipment</x-kicker><h2 class="h2">Workforce,<br>ready to mobilise.</h2>
      <p>Qualified professionals and skilled trades across every construction discipline, including Aramco Approved and TUV-certified categories.</p>
      <figure><img src="{{ asset('assets/img/crew-walking.jpg') }}" alt="Crew walking along a pipe rack" loading="lazy"></figure>
      <a class="btn" href="{{ route('manpower') }}">All manpower categories {{ icon('arrow') }}</a></div>
    <div class="acc" data-acc-single>
      @foreach ($groups as $i => $g)
        <div @class(['acc__i', 'is-open' => $i === 0]) data-acc-item><button class="acc__h" data-acc aria-expanded="{{ $i ? 'false' : 'true' }}"><span class="n">{{ sprintf('%02d', $i + 1) }}</span><b>{{ $g->title }}</b><span class="c">{{ sprintf('%02d', $g->roles->count()) }}</span><span class="pm">{{ icon('plus') }}</span></button>
          <div class="acc__b"><ul>@foreach ($g->roles as $r)<li>{{ $r->name }}@if ($r->qualifier)<em>{{ $r->qualifier }}</em>@endif</li>@endforeach</ul></div></div>
      @endforeach
    </div>
  </div>
</section>

@if ($features->count())
<section class="why">
  <div class="wrap">
    <div class="why__h"><x-kicker>Why choose AACC</x-kicker><h2 class="h2">Execution confidence.</h2></div>
    <div class="why__g">@foreach ($features as $i => $f)<div class="wy"><span class="wy__n">{{ sprintf('%02d', $i + 1) }}</span><h3>{{ $f->title }}</h3><p>{{ $f->text }}</p></div>@endforeach</div>
  </div>
</section>
@endif

<x-mission image="assets/img/scaffold-column.jpg" />

@if ($clients->count())
<section class="cl">
  <div class="wrap">
    <div class="cl__h"><x-kicker>Clients</x-kicker><h2 class="h2">Organisations we have served</h2><p>Client logos as listed in the AACC company profile.</p><a class="tlink" href="{{ route('clients') }}">Clients &amp; partners {{ icon('arrow') }}</a></div>
    <ul class="logos">@foreach ($clients as $c)<li><img src="{{ media($c->logo) }}" alt="{{ $c->name }}" loading="lazy"></li>@endforeach</ul>
  </div>
</section>
@endif

<x-cta />
@endsection
