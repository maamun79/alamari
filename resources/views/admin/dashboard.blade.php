@extends('admin.layout', ['pageTitle' => 'Dashboard'])

@section('content')
@if ($missing->count())
  <div class="note note--warn"><b>Contact details still missing:</b> {{ $missing->implode(', ') }}. They are hidden on the website until filled in. <a href="{{ route('admin.company') }}">Add them now →</a></div>
@endif
<div class="cards">
  <a class="card card--hl" href="{{ route('admin.inquiries.index') }}"><span class="card__n">{{ $unread }}</span><span class="card__l">New inquiries</span></a>
  @foreach ($counts as [$label, $n, $r])
    <a class="card" href="{{ route($r) }}"><span class="card__n">{{ $n }}</span><span class="card__l">{{ $label }}</span></a>
  @endforeach
</div>
<div class="panel">
  <div class="panel__h"><h2>Latest inquiries</h2><a href="{{ route('admin.inquiries.index') }}">See all →</a></div>
  @forelse ($latest as $q)
    <a class="row-link" href="{{ route('admin.inquiries.show', $q) }}"><span>@if (! $q->read_at)<span class="dot" title="New"></span>@endif<b>{{ $q->name }}</b>@if ($q->company) · {{ $q->company }}@endif</span><span class="muted">{{ $q->type }}</span><span class="muted">{{ $q->created_at->diffForHumans() }}</span></a>
  @empty
    <p class="empty">No inquiries yet. Messages sent from the website’s Contact page will appear here.</p>
  @endforelse
</div>
<div class="panel">
  <div class="panel__h"><h2>Quick guide</h2></div>
  <ul class="guide">
    <li><b>Change the homepage banner</b> — Homepage slides</li>
    <li><b>Add or edit a service page</b> — Services</li>
    <li><b>Update job roles</b> — Manpower → open a group</li>
    <li><b>Add a client logo</b> — Client logos → Add</li>
    <li><b>Edit the About text, mission or vision</b> — Page text</li>
    <li><b>Phone, email, address, map</b> — Contact details</li>
  </ul>
</div>
@endsection
