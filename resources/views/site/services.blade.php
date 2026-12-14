@extends('layouts.site', ['page' => 'services', 'title' => 'Services'])

@section('content')
<x-phero page="services" crumb="Services" />
<section class="svl"><div class="wrap svl__g">
  @foreach ($services as $i => $s)
    <a class="sv" href="{{ route('service', $s) }}"><figure><img src="{{ media($s->image) }}" alt="{{ $s->title }}" loading="lazy"></figure>
      <div class="sv__b"><span class="sv__n">{{ sprintf('%02d', $i + 1) }}</span><span class="sv__g">{{ $s->group }}</span><h3>{{ $s->title }}</h3><p>{{ $s->short }}</p><span class="rc__go">View details {{ icon('arrow') }}</span></div></a>
  @endforeach
</div></section>
<x-cta />
@endsection
