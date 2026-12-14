@extends('admin.layout', ['pageTitle' => $title])

@if (Route::has("admin.$route.create"))
@section('actions')<a class="b b--p" href="{{ route("admin.$route.create") }}">+ Add {{ $singular }}</a>@endsection
@endif

@section('content')
@if ($intro)<p class="intro">{{ $intro }}</p>@endif
<div class="panel panel--flush">
  <table class="tbl">
    <thead><tr>@foreach ($columns as [$label])<th>{{ $label }}</th>@endforeach<th class="tbl__a"></th></tr></thead>
    <tbody>
      @forelse ($items as $item)
        <tr>
          @foreach ($columns as $i => [$label, $cb])
            <td @class(['tbl__main' => $i === 1 || ($i === 0 && $label !== '')])>@if ($i === 1 || ($i === 0 && $label !== ''))<a href="{{ route("admin.$route.edit", $item) }}">{{ $cb($item) }}</a>@else{{ $cb($item) }}@endif</td>
          @endforeach
          <td class="tbl__a"><a class="b b--s" href="{{ route("admin.$route.edit", $item) }}">Edit</a></td>
        </tr>
      @empty
        <tr><td colspan="{{ count($columns) + 1 }}" class="empty">Nothing here yet. Use “Add {{ $singular }}” to create the first one.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
