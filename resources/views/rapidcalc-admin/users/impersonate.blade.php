@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('rapidcalc.admin.users.index') }}">← Users & roles</a><h1>Login as user</h1></div></div>
<form class="panel cg-team-panel cg-team-form" method="post" action="{{ route('rapidcalc.admin.users.impersonate.start',$member) }}">
@csrf
<h2>{{ $member->name }}</h2>
<p class="muted">{{ $member->email }} · {{ \App\Support\CalculatorGroveAccess::ROLES[$role] }}</p>
<p>Switch to this workspace for up to {{ $minutes }} minutes. You will have the selected user’s permissions, and your actions will be recorded under your owner account. The user's password, password-change requirement and existing sessions will not be changed.</p>
<div class="field"><label for="current_password">Confirm your owner password</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password"></div>
<div class="cg-team-actions"><a class="button" href="{{ route('rapidcalc.admin.users.index') }}">Cancel</a><button class="button primary" type="submit">Login as user</button></div>
</form>
@endsection
