@extends('admin.layout', ['pageTitle' => $item->exists ? 'Edit '.$singular : 'Add '.$singular])

@section('crumbs')<a class="crumb" href="{{ route("admin.$route.index") }}">← {{ $title }}</a>@endsection

@section('content')
<form class="panel form" method="post" enctype="multipart/form-data" action="{{ $item->exists ? route("admin.$route.update", $item) : route("admin.$route.store") }}">
  @csrf
  @if ($item->exists) @method('PUT') @endif
  @foreach ($fields as $name => $f)
    @include('admin.partials.field', ['name' => $name, 'f' => $f, 'value' => old($name, $item->$name)])
  @endforeach
  <div class="form__bar">
    <button class="b b--p" type="submit">{{ $item->exists ? 'Save changes' : 'Create '.$singular }}</button>
    <a class="b" href="{{ route("admin.$route.index") }}">Cancel</a>
  </div>
</form>
@if ($item->exists && Route::has("admin.$route.destroy"))
<form class="danger" method="post" action="{{ route("admin.$route.destroy", $item) }}" data-confirm="Delete this {{ $singular }}? This cannot be undone.">
  @csrf @method('DELETE')
  <button class="b b--danger" type="submit">Delete {{ $singular }}</button>
</form>
@endif
@endsection
