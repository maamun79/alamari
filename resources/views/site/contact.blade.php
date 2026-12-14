@extends('layouts.site', ['page' => 'contact', 'title' => 'Contact Us'])

@section('content')
@php
  $info = array_filter([
    ['pin', 'Head office', setting('address')],
    ['phone', 'Telephone', setting('phone')],
    ['mail', 'Email', setting('email')],
    ['clock', 'Working hours', setting('hours')],
    ['doc', 'Commercial Registration', setting('cr_number')],
  ], fn ($r) => filled($r[2]));
  $types = \App\Models\Inquiry::TYPES;
@endphp
<x-phero page="contact" crumb="Contact" />
<section class="ct">
  <div class="wrap ct__in">
    <div class="ct__info"><x-kicker>Contact information</x-kicker>
      <ul>
        @foreach ($info as [$ic, $label, $val])
          <li>{{ icon($ic) }}<div><b>{{ $label }}</b>
            @if ($ic === 'phone')<span class="nb"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $val) }}">{{ $val }}</a></span>
            @elseif ($ic === 'mail')<span class="nb"><a href="mailto:{{ $val }}">{{ $val }}</a></span>
            @else<span class="nb">{!! nl2br(e($val)) !!}@if ($ic === 'pin')<br>{{ setting('country') }}@endif</span>@endif
          </div></li>
        @endforeach
      </ul></div>

    <form class="form" method="post" action="{{ route('contact.send') }}" id="inquiry" novalidate>
      @csrf
      <x-kicker light>Business inquiry</x-kicker><h2>Tell us about your project</h2>
      @if (session('sent'))
        <p class="fmsg fmsg--ok" role="status">Thank you — your inquiry has been sent. Our team will be in touch.</p>
      @elseif ($errors->any())
        <p class="fmsg fmsg--err" role="alert">Please check the highlighted fields.</p>
      @endif
      <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
      <div class="frow">
        <label>Full name *<input name="name" value="{{ old('name') }}" required maxlength="120" @error('name') aria-invalid="true" @enderror>@error('name')<small class="ferr">{{ $message }}</small>@enderror</label>
        <label>Company<input name="company" value="{{ old('company') }}" maxlength="160"></label>
      </div>
      <div class="frow">
        <label>Email *<input type="email" name="email" value="{{ old('email') }}" required maxlength="160" @error('email') aria-invalid="true" @enderror>@error('email')<small class="ferr">{{ $message }}</small>@enderror</label>
        <label>Phone<input type="tel" name="phone" value="{{ old('phone') }}" maxlength="40"></label>
      </div>
      <div class="frow">
        <label>Inquiry type<select name="type">@foreach ($types as $t)<option @selected(old('type') === $t)>{{ $t }}</option>@endforeach</select></label>
        <label>Service<select name="service"><option value="">— Select —</option>@foreach ($services as $t)<option @selected(old('service', request('service')) === $t)>{{ $t }}</option>@endforeach</select></label>
      </div>
      <label>Project details *<textarea name="message" rows="5" required maxlength="5000" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>@error('message')<small class="ferr">{{ $message }}</small>@enderror</label>
      <div class="form__f"><button class="btn" type="submit">Send inquiry {{ icon('arrow') }}</button></div>
    </form>
  </div>
</section>
@if ($map = setting('map_embed'))
<section class="map map--live"><iframe src="{{ $map }}" title="AACC office location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></section>
@endif
@endsection
