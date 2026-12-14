@props(['image', 'plain' => false])
<section @class(['quote', 'quote--plain' => $plain])>
  <img src="{{ asset($image) }}" alt="" loading="lazy">
  <div class="wrap quote__in">
    <div class="quote__c"><x-kicker light>Mission</x-kicker><p>{{ setting('mission') }}</p></div>
    <div class="quote__c"><x-kicker light>Vision</x-kicker><p>{{ setting('vision') }}</p></div>
  </div>
</section>
