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
@if(!$mustChange && \App\Support\CalculatorGroveAuthors::canAssign(request()))
<form class="panel cg-team-panel cg-team-form" method="post" action="{{ route('rapidcalc.admin.account.author') }}">@csrf @method('PUT')
<h2>Public author profile</h2>
<p class="muted">Set your own public display name and optional bio. This does not change your private sign-in account or historical article bylines.</p>
<div class="field"><label for="public_author_name">Public author name</label><input id="public_author_name" name="public_author_name" maxlength="120" value="{{ old('public_author_name',auth()->user()->public_author_name) }}"><small>Leave blank to use the CalculatorGrove brand.</small></div>
<div class="field"><label for="public_author_bio">Public bio (optional)</label><textarea id="public_author_bio" name="public_author_bio" maxlength="500" rows="3">{{ old('public_author_bio',auth()->user()->public_author_bio) }}</textarea></div>
<button class="button primary" type="submit">Save public profile</button>
</form>
@endif
@endsection
