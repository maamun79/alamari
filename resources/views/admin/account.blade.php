@extends('admin.layout', ['pageTitle' => 'My account'])

@section('content')
<form class="panel form" method="post" action="{{ route('admin.account.update') }}">
  @csrf @method('PUT')
  @include('admin.partials.field', ['name' => 'name', 'f' => ['label' => 'Your name', 'rules' => 'required'], 'value' => old('name', $user->name)])
  @include('admin.partials.field', ['name' => 'email', 'f' => ['label' => 'Email (used to sign in)', 'type' => 'email', 'rules' => 'required'], 'value' => old('email', $user->email)])
  <div class="f"><label class="f__l" for="f-password">New password</label><input id="f-password" type="password" name="password" autocomplete="new-password"><p class="f__h">Leave empty to keep your current password. At least 10 characters.</p>@error('password')<p class="f__e">{{ $message }}</p>@enderror</div>
  <div class="f"><label class="f__l" for="f-password_confirmation">Repeat new password</label><input id="f-password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
  <div @class(['f', 'f--err' => $errors->has('current_password')])><label class="f__l" for="f-current">Current password<span class="req">*</span></label><input id="f-current" type="password" name="current_password" required autocomplete="current-password"><p class="f__h">Needed to confirm any change.</p>@error('current_password')<p class="f__e">{{ $message }}</p>@enderror</div>
  <div class="form__bar"><button class="b b--p" type="submit">Save changes</button></div>
</form>
@endsection
