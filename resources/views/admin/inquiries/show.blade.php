@extends('admin.layout', ['pageTitle' => 'Inquiry from '.$item->name])

@section('crumbs')<a class="crumb" href="{{ route('admin.inquiries.index') }}">← Inquiries</a>@endsection
@section('actions')<a class="b b--p" href="mailto:{{ $item->email }}?subject={{ rawurlencode('Re: your inquiry to AACC') }}">Reply by email</a>@endsection

@section('content')
<div class="panel">
  <dl class="dl">
    <dt>Name</dt><dd>{{ $item->name }}</dd>
    <dt>Company</dt><dd>{{ $item->company ?: '—' }}</dd>
    <dt>Email</dt><dd><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></dd>
    <dt>Phone</dt><dd>@if ($item->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $item->phone) }}">{{ $item->phone }}</a>@else — @endif</dd>
    <dt>Inquiry type</dt><dd>{{ $item->type ?: '—' }}</dd>
    <dt>Service</dt><dd>{{ $item->service ?: '—' }}</dd>
    <dt>Received</dt><dd>{{ $item->created_at->format('l, d F Y \a\t H:i') }}</dd>
  </dl>
  <h2 class="sub">Message</h2>
  <div class="msg">{!! nl2br(e($item->message)) !!}</div>
</div>
<form class="danger" method="post" action="{{ route('admin.inquiries.destroy', $item) }}" data-confirm="Delete this inquiry? This cannot be undone.">
  @csrf @method('DELETE')<button class="b b--danger" type="submit">Delete inquiry</button>
</form>
@endsection
