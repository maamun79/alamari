@props(['title' => 'Ready to mobilise', 'outline' => 'for your next project?'])
<section class="cta">
  <img src="{{ asset('assets/img/welder-blue.jpg') }}" alt="" class="cta__bg" loading="lazy">
  <div class="wrap cta__in"><div><x-kicker light>Enquiries</x-kicker><h2>{{ $title }}<br>{{ $outline }}</h2></div>
    <div class="cta__r"><p>Share your scope, schedule and manpower categories. Our team will respond with a tailored proposal.</p><div class="btns"><a class="btn" href="{{ route('contact') }}">Contact us {{ icon('arrow') }}</a><a class="btn btn--o" href="{{ route('services') }}">Our services</a></div></div></div>
</section>
