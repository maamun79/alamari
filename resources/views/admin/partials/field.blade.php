@php
  $type = $f['type'] ?? 'text';
  $label = $f['label'] ?? $f[0] ?? $name;
  $help = $f['help'] ?? null;
  $required = str_contains(is_array($f['rules'] ?? '') ? implode('|', array_filter($f['rules'], 'is_string')) : ($f['rules'] ?? ''), 'required');
  $err = $errors->first($name);
@endphp
@if ($type === 'checkbox')
  <div class="f f--chk"><input type="hidden" name="{{ $name }}" value="0"><label class="chk"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)> {{ $label }}</label></div>
@elseif ($type === 'roles')
  <div class="f">
    <span class="f__l">{{ $label }}</span>
    <p class="f__h">One row per role. The note is optional, e.g. “Aramco Approved &amp; Non-Aramco” or “TUV”. Empty rows are ignored.</p>
    @php $roles = old('roles', isset($item) && $item->exists ? $item->roles->map->only('name', 'qualifier')->all() : []); @endphp
    <table class="roles" data-roles>
      <thead><tr><th>Role</th><th>Note (optional)</th><th></th></tr></thead>
      <tbody>
        @foreach (array_values($roles) as $k => $r)
          <tr><td><input name="roles[{{ $k }}][name]" value="{{ $r['name'] ?? '' }}" maxlength="160"></td><td><input name="roles[{{ $k }}][qualifier]" value="{{ $r['qualifier'] ?? '' }}" maxlength="80"></td><td><button type="button" class="b b--s" data-remove aria-label="Remove role">Remove</button></td></tr>
        @endforeach
      </tbody>
    </table>
    <button type="button" class="b b--s" data-add-role>+ Add role</button>
  </div>
@else
  <div @class(['f', 'f--err' => $err])>
    <label class="f__l" for="f-{{ $name }}">{{ $label }}@if ($required && $type !== 'image')<span class="req" title="Required">*</span>@endif</label>
    @if ($type === 'textarea' || $type === 'lines')
      <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? ($type === 'lines' ? 7 : 4) }}" @if ($required) required @endif>{{ $value }}</textarea>
    @elseif ($type === 'select')
      <select id="f-{{ $name }}" name="{{ $name }}">@foreach ($f['options'] as $k => $v)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $v }}</option>@endforeach</select>
    @elseif ($type === 'icon')
      <div class="icons">@foreach ($f['options'] as $k => $v)<label class="icons__o" title="{{ $v }}"><input type="radio" name="{{ $name }}" value="{{ $k }}" @checked($value === $k)>{{ dicon($k) }}<span>{{ $v }}</span></label>@endforeach</div>
    @elseif ($type === 'image')
      @php $shown = $value ?: ($f['default'] ?? null); @endphp
      <div class="img">
        <img src="{{ $shown ? asset($shown) : '' }}" alt="" data-preview @if (! $shown) hidden @endif>
        <div><input type="file" id="f-{{ $name }}" name="{{ $name }}" accept="{{ str_contains(is_string($f['rules'] ?? '') ? $f['rules'] : '', 'ico') ? 'image/png,image/x-icon,.ico' : 'image/jpeg,image/png,image/webp' }}" data-image @if ($required && ! $value) required @endif>
        <p class="f__h">{{ $value ? 'Choose a file only if you want to replace the current image.' : (isset($f['default']) ? 'Currently showing the original. Choose a file to replace it.' : '') }}</p>
        @if ($value && isset($f['default']))<label class="chk"><input type="checkbox" name="{{ $name }}_reset" value="1"> Remove this and go back to the original</label>@endif</div>
      </div>
    @elseif ($type === 'number')
      <input id="f-{{ $name }}" type="number" name="{{ $name }}" value="{{ $value }}" min="0" class="w-s">
    @else
      @if (! empty($f['prefix']))<div class="pre"><span>{{ $f['prefix'] }}</span>@endif
      <input id="f-{{ $name }}" type="{{ $type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text') }}" name="{{ $name }}" value="{{ $value }}" @if ($required) required @endif>
      @if (! empty($f['prefix']))</div>@endif
    @endif
    @if ($err)<p class="f__e">{{ $err }}</p>@endif
    @if ($help)<p class="f__h">{!! $help !!}</p>@endif
  </div>
@endif
