@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('rapidcalc.admin.users.index') }}">← Users & roles</a><h1>{{ $member ? 'Manage team user' : 'Add team user' }}</h1></div></div>
<form class="panel cg-team-panel cg-team-form" method="post" action="{{ $member?route('rapidcalc.admin.users.update',$member):route('rapidcalc.admin.users.store') }}">@csrf @if($member)@method('PUT')@endif
<div class="field"><label for="name">Full name</label><input id="name" name="name" required maxlength="120" value="{{ old('name',$member?->name) }}"></div>
<div class="field"><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="254" value="{{ old('email',$member?->email) }}"></div>
<div class="field"><label for="public_author_name">Public author name</label><input id="public_author_name" name="public_author_name" maxlength="120" value="{{ old('public_author_name',$member?->public_author_name) }}"><small>Required for the Author role. Use a display name the user has approved. Leave blank for CalculatorGrove attribution; login email and full name are never copied automatically.</small></div>
<div class="field"><label for="public_author_bio">Public author bio (optional)</label><textarea id="public_author_bio" name="public_author_bio" maxlength="500" rows="3">{{ old('public_author_bio',$member?->public_author_bio) }}</textarea><small>Appears on their public profile only after a linked article is published. Do not include private contact details or unverified credentials.</small></div>
<div class="field"><label for="role">Role</label><select id="role" name="role" required>@foreach($roles as $value=>$label)<option value="{{ $value }}" @selected(old('role',$member?->admin_role)===$value)>{{ $label }}</option>@endforeach</select></div>
@if($member)<div class="field"><label for="active">Admin access</label><select id="active" name="active" required><option value="1" @selected((string)old('active',(int)$member->is_rapidcalc_admin)==='1')>Active</option><option value="0" @selected((string)old('active',(int)$member->is_rapidcalc_admin)==='0')>Disabled</option></select><small>Disabling access preserves their account and activity history.</small></div>@endif
<div class="field"><label for="password">{{ $member ? 'Reset temporary password (optional)' : 'Temporary password' }}</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="12" @required(!$member)><small>At least 12 characters, with upper and lower case, a number and a symbol. The user must change it at next login.</small>
@include('rapidcalc-admin.users.password-tools')
</div>
<div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" @required(!$member)></div>
<div class="cg-team-actions"><a class="button" href="{{ route('rapidcalc.admin.users.index') }}">Cancel</a><button class="button primary" type="submit">Save user</button></div>
</form>
@endsection
