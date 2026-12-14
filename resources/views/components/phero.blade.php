@props(['crumb', 'page' => null, 'title' => null, 'outline' => null, 'lead' => null, 'image' => null, 'position' => 'center', 'number' => null, 'parent' => null])
@php
  // Inner pages pass page="about" etc.; the banner text and photo then come from Admin → Page banners.
  if ($page) {
      $hero = \App\Models\PageHero::for($page);
      [$title, $outline, $lead, $image, $position] = [$hero->fill_in($hero->title), $hero->fill_in($hero->title_outline), $hero->fill_in($hero->lead), $hero->image, $hero->image_position];
  }
@endphp
<section @class(['phero', 'phero--svc' => $number])>
  <img class="phero__bg" src="{{ media($image) }}" alt="" style="object-position:{{ $position }}">
  <div class="wrap phero__in">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span>@if ($parent)<a href="{{ route($parent[0]) }}">{{ $parent[1] }}</a><span>/</span>@endif{{ $crumb }}</nav>
    @if ($number)<span class="phero__n">{{ sprintf('%02d', $number) }}</span>@endif
    <h1>{{ $title }}@if ($outline)<br><span>{{ $outline }}</span>@endif</h1>
    @if ($lead)<p>{{ $lead }}</p>@endif
  </div>
</section>
