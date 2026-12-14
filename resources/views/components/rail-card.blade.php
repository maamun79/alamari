@props(['service', 'n'])
<a class="rc" href="{{ route('service', $service) }}"><img src="{{ media($service->image) }}" alt="{{ $service->title }}" loading="lazy">
  <span class="rc__n">{{ sprintf('%02d', $n) }}</span><div class="rc__b"><h3>{{ $service->title }}</h3><p>{{ $service->short }}</p><span class="rc__go">View details {{ icon('arrow') }}</span></div></a>
