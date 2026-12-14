@extends('layouts.site', ['page' => 'service', 'title' => $service->title, 'description' => $service->short])

@section('content')
<x-phero :crumb="$service->title" :title="$service->title" :lead="$service->short" :image="$service->image" :number="$number" :parent="['services', 'Services']" />
<section class="intro">
  <div class="wrap intro__in">
    <div class="intro__side">{{ dicon($service->icon, 'di di--xl') }}<a class="btn" href="{{ route('contact', ['service' => $service->title]) }}">Request this service {{ icon('arrow') }}</a></div>
    <div class="intro__b"><x-kicker>Service introduction</x-kicker><p class="lead lead--xl">{{ $service->intro }}</p></div>
  </div>
</section>
@if ($scope = $service->workItems())
<section class="scope">
  <div class="wrap scope__in">
    <div><x-kicker light>Scope of work</x-kicker><h2 class="h2">What’s included</h2></div>
    <ol class="scope__l">@foreach ($scope as $j => $x)<li><span>{{ sprintf('%02d', $j + 1) }}</span>{{ $x }}</li>@endforeach</ol>
  </div>
</section>
@endif
@if ($caps = $service->capabilityList())
<section class="caps">
  <div class="caps__row"><figure><img src="{{ asset(str_contains((string) $service->image, 'pipe-rack') ? 'assets/img/plant-steel.jpg' : 'assets/img/pipe-rack.jpg') }}" alt="" loading="lazy"></figure>
    <div class="caps__b"><x-kicker>Capabilities</x-kicker><h2 class="h2">The team behind it.</h2><ul class="checks">@foreach ($caps as $c)<li>{{ icon('check') }}{{ $c }}</li>@endforeach</ul><a class="tlink" href="{{ route('manpower') }}">All manpower categories {{ icon('arrow') }}</a></div></div>
</section>
@endif
@if ($related->count())
<section class="svc svc--rel">
  <div class="wrap svc__h"><div><x-kicker light>Related services</x-kicker><h2 class="h2">Keep exploring</h2></div><div class="svc__r"><a class="tlink tlink--lt" href="{{ route('services') }}">All services {{ icon('arrow') }}</a></div></div>
  <div class="rail rail--3 wrap">@foreach ($related as $r)<x-rail-card :service="$r" :n="$r->sort" />@endforeach</div>
</section>
@endif
<x-cta :title="'Need '.$service->title" outline="on your project?" />
@endsection
