@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><h1>My account</h1><p class="muted">{{ auth()->user()->email }}</p></div></div>
@if($mustChange)<div class="alert" role="alert">Change your temporary password before using the workspace.</div>@endif
<form class="panel cg-team-panel cg-team-form" method="post" action="{{ route('rapidcalc.admin.account.password') }}">@csrf @method('PUT')
<h2>Change password</h2><div class="field"><label for="current_password">Current password</label><input id="current_password" name="current_password" required type="password" autocomplete="current-password"></div>
<div class="field"><label for="password">New password</label><input id="password" name="password" required type="password" minlength="12" autocomplete="new-password"><small>At least 12 characters, including upper and lower case, numbers and symbols.</small>
@include('rapidcalc-admin.users.password-tools')
</div>
<div class="field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" required type="password" autocomplete="new-password"></div>
<button class="button primary" type="submit">Change password</button></form>
@endsection
