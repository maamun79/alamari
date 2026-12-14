<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Sign in · {{ brand('name') }} Admin</title>
<link rel="icon" href="{{ brand('favicon') }}">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/admin.css') }}?v={{ filemtime(public_path('assets/admin.css')) }}">
</head>
<body class="login">
<form class="login__box" method="post" action="{{ route('admin.login') }}">
  @csrf
  <img src="{{ brand('logo') }}" alt="{{ brand('name') }}" width="72" height="72">
  <h1>Website admin</h1>
  <p>Sign in to manage the {{ brand('name') }} website.</p>
  @error('email')<div class="flash flash--err" role="alert">{{ $message }}</div>@enderror
  <label class="f"><span class="f__l">Email</span><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
  <label class="f"><span class="f__l">Password</span><input type="password" name="password" required autocomplete="current-password"></label>
  <label class="chk"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
  <button class="b b--p b--full" type="submit">Sign in</button>
</form>
</body>
</html>
