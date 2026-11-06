@extends('rapidcalc-admin.layout')
@section('content')
<section class="login-card panel">
 <span class="eyebrow">YOUR CALCULATOR WORKSPACE</span><h1>Welcome back.</h1><p class="muted">Sign in to manage your calculators and content.</p>
 <form method="post" action="{{ route('rapidcalc.admin.login') }}" class="login-form">@csrf
 <div class="field"><label for="email">Administrator email</label><input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required autofocus></div>
 <div class="field"><label for="password">Password</label><div class="password-field"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" class="password-toggle" id="toggle-password" aria-controls="password" aria-pressed="false">Show</button></div></div>
 <button class="button primary full-width" type="submit">Sign in to workspace <span aria-hidden="true">→</span></button>
 </form>
 <p class="login-note">Use the administrator account created during setup.</p>
</section>
@endsection
