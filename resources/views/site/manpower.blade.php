@extends('layouts.site', ['page' => 'manpower', 'title' => 'Manpower & Equipment'])

@section('content')
<x-phero page="manpower" crumb="Manpower & Equipment" />
<section class="mgnav"><div class="wrap mgnav__in">@foreach ($groups as $i => $g)<a href="#{{ $g->slug }}"><span>{{ sprintf('%02d', $i + 1) }}</span>{{ $g->title }}</a>@endforeach</div></section>
<section class="mgs"><div class="wrap">
  @foreach ($groups as $i => $g)
    <article class="mg" id="{{ $g->slug }}"><figure><img src="{{ media($g->image) }}" alt="" loading="lazy"><span class="mg__n">{{ sprintf('%02d', $i + 1) }}</span></figure>
      <div class="mg__b"><h2>{{ $g->title }}</h2><span class="mg__c">{{ sprintf('%02d', $g->roles->count()) }} categories</span><ul>@foreach ($g->roles as $r)<li><b>{{ $r->name }}</b>@if ($r->qualifier)<em>{{ $r->qualifier }}</em>@endif</li>@endforeach</ul></div></article>
  @endforeach
  @if ($note = setting('manpower_note'))<p class="mgs__note">{{ $note }}</p>@endif
</div></section>
<section class="eq">
  <img src="{{ asset('assets/img/equipment-fleet.jpg') }}" alt="" loading="lazy">
  <div class="wrap eq__in"><div><x-kicker light>Equipment services</x-kicker><h2 class="h2">Equipment, operated by certified people.</h2>
    <p>Operators for all equipment (Aramco Approved &amp; TUV), Riggers I, II &amp; III, drivers and diesel mechanics. Equipment availability is confirmed per project on request.</p>
    <a class="btn" href="{{ route('services') }}">Our services {{ icon('arrow') }}</a></div></div>
</section>
<x-cta title="Request manpower" outline="for your project." />
@endsection
