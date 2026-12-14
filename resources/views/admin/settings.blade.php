@extends('admin.layout', ['pageTitle' => $title])

@section('content')
<p class="intro">{{ $intro }}</p>
<form class="panel form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.save') }}">
  @csrf @method('PUT')
  <input type="hidden" name="_screen" value="{{ $screen }}">
  @foreach ($fields as $key => $f)
    @include('admin.partials.field', ['name' => $key, 'f' => ['label' => $f[0], 'type' => $f[1], 'rules' => $f[2], 'help' => isset($f[3]) ? e($f[3]) : null, 'rows' => $f[1] === 'textarea' ? 4 : null] + ($f[4] ?? []), 'value' => old($key, $values[$key] ?? '')])
  @endforeach
  <div class="form__bar"><button class="b b--p" type="submit">Save changes</button></div>
</form>
@endsection
