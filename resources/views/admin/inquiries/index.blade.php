@extends('admin.layout', ['pageTitle' => 'Inquiries'])

@section('content')
<p class="intro">Messages sent from the Contact page of the website. New ones are marked with a dot.</p>
<div class="panel panel--flush">
  <table class="tbl">
    <thead><tr><th>From</th><th>Type</th><th>Service</th><th>Received</th><th class="tbl__a"></th></tr></thead>
    <tbody>
      @forelse ($items as $q)
        <tr @class(['is-new' => ! $q->read_at])>
          <td class="tbl__main"><a href="{{ route('admin.inquiries.show', $q) }}">@if (! $q->read_at)<span class="dot"></span>@endif{{ $q->name }}</a><div class="muted">{{ $q->company ?: $q->email }}</div></td>
          <td>{{ $q->type }}</td><td>{{ $q->service ?: '—' }}</td>
          <td><span title="{{ $q->created_at->format('d M Y, H:i') }}">{{ $q->created_at->format('d M Y') }}</span></td>
          <td class="tbl__a"><a class="b b--s" href="{{ route('admin.inquiries.show', $q) }}">Open</a></td>
        </tr>
      @empty
        <tr><td colspan="5" class="empty">No inquiries yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $items->links() }}
@endsection
