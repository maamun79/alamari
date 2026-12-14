@extends('layouts.site', ['page' => 'clients', 'title' => 'Clients & Partners'])

@section('content')
<x-phero page="clients" crumb="Clients" />
<section class="cl cl--page"><div class="wrap">
  <div class="cl__h"><x-kicker>Client listing</x-kicker><h2 class="h2">{{ $clients->count() }} organisations</h2><p>Logos shown for reference; trademarks belong to their respective owners.</p></div>
  <ul class="logos logos--named">@foreach ($clients as $c)<li><img src="{{ media($c->logo) }}" alt="{{ $c->name }}" loading="lazy"><span>{{ $c->name }}</span></li>@endforeach</ul>
</div></section>
<section class="quote quote--plain"><img src="{{ asset('assets/img/pipes-white.jpg') }}" alt="" loading="lazy"><div class="wrap quote__in"><div class="quote__c quote__c--wide"><x-kicker light>Partnership</x-kicker><p>{{ setting('mission') }}</p></div></div></section>
<x-cta />
@endsection
