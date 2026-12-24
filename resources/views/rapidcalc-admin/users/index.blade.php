@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><h1>Users & roles</h1><p class="muted">Manage team access without sharing the owner login.</p></div><a class="button primary" href="{{ route('rapidcalc.admin.users.create') }}">＋ Add user</a></div>
<div class="panel cg-team-panel">
<div class="cg-team-scroll"><table class="cg-team-table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Access</th><th></th></tr></thead><tbody>
@forelse($members as $member)<tr><td>{{ $member->name }}<br><small>Public byline: {{ \App\Support\CalculatorGroveAuthors::publicName($member) ?? 'CalculatorGrove' }}</small></td><td>{{ $member->email }}</td><td>{{ $roles[$member->admin_role] ?? 'Unknown' }}</td><td>{{ $member->is_rapidcalc_admin ? 'Active' : 'Disabled' }}@if($member->admin_must_change_password) · Password change required @endif</td><td>@if($member->admin_role!=='owner')<div class="cg-team-actions">
<a class="button button-small" href="{{ route('rapidcalc.admin.users.edit',$member) }}">Manage</a>
@if(\App\Support\CalculatorGroveImpersonation::canSwitchTo($member))
<a class="button button-small" href="{{ route('rapidcalc.admin.users.impersonate.confirm',$member) }}">Login as user</a>
@else
<small>Login as unavailable</small>
@endif
</div>@else<small>Protected owner</small>@endif</td></tr>@empty<tr><td colspan="5">No team accounts.</td></tr>@endforelse
</tbody></table></div>
<div class="cg-team-pagination">@if($members->previousPageUrl())<a class="button" href="{{ $members->previousPageUrl() }}">← Previous</a>@endif <span>Page {{ $members->currentPage() }} of {{ $members->lastPage() }}</span> @if($members->nextPageUrl())<a class="button" href="{{ $members->nextPageUrl() }}">Next →</a>@endif</div>
</div>
<div class="panel cg-team-panel"><h2>Permissions</h2><div class="cg-team-scroll"><table class="cg-team-table"><thead><tr><th>Role</th><th>Access</th></tr></thead><tbody><tr><td>Owner</td><td>All admin features, users, activity, ads and support.</td></tr><tr><td>Content manager</td><td>Manage and publish calculators, blog articles and guides.</td></tr><tr><td>Calculator editor</td><td>Create and edit calculator drafts; preview published pages.</td></tr><tr><td>Blog editor</td><td>Create and edit blog and guide drafts; preview published articles.</td></tr><tr><td>Author (own publishing)</td><td>Create, preview, edit and publish their own assigned blogs/guides only. No calculator, user or other admin permissions.</td></tr></tbody></table></div></div>
@endsection
