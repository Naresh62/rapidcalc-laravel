@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><h1>Activity log</h1><p class="muted">Recent sign-ins, team changes and content saves.</p></div></div>
<div class="panel cg-team-panel"><div class="cg-team-scroll"><table class="cg-team-table"><thead><tr><th>Time</th><th>User</th><th>Action</th><th>Item</th></tr></thead><tbody>@forelse($events as $event)<tr><td>{{ $event->created_at }}</td><td>{{ $event->actor_name ?? 'User #'.$event->actor_id }}</td><td>{{ ucfirst(str_replace('_',' ',$event->action)) }}</td><td>{{ $event->subject_type }} @if($event->subject_id)#{{ $event->subject_id }}@endif</td></tr>@empty<tr><td colspan="4">No activity recorded yet.</td></tr>@endforelse</tbody></table></div>
<div class="cg-team-pagination">@if($events->previousPageUrl())<a class="button" href="{{ $events->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $events->currentPage() }} of {{ $events->lastPage() }}</span>@if($events->nextPageUrl())<a class="button" href="{{ $events->nextPageUrl() }}">Next →</a>@endif</div></div>
@endsection
