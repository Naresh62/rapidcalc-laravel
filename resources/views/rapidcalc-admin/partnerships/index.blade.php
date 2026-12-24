@extends('rapidcalc-admin.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-monetization-v166.css') }}?v=166">
@php($sponsorshipEnabled=(bool)$settings->sponsorships_enabled)
<div class="page-heading"><div><span class="eyebrow">MONETIZATION</span><h1>Brand partnerships</h1><p class="muted">Direct sponsors, uploaded banners and scheduled campaigns.</p></div><div class="cg-ad-actions"><a class="button" href="{{ route('rapidcalc.admin.ads.partnerships.brands.create') }}">Add brand</a><a class="button primary" href="{{ route('rapidcalc.admin.ads.partnerships.campaigns.create') }}">Add campaign</a></div></div>
<nav class="cg-ad-tabs" aria-label="Monetization"><a href="{{ route('rapidcalc.admin.ads.index') }}">Ads &amp; placements</a><a aria-current="page" href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Brand partnerships</a></nav>
<div class="cg-ad-stats">
 <div class="panel cg-ad-stat"><span>Brands</span><strong>{{ $brands->count() }}</strong></div>
 <div class="panel cg-ad-stat"><span>Campaigns</span><strong>{{ $campaigns->total() }}</strong></div>
 <div class="panel cg-ad-stat"><span>Direct sponsorships</span><strong>{{ $sponsorshipEnabled?'On':'Off' }}</strong><small>{{ !$settings->enabled?'All-ads master is off':($demo?'Demo mode active':'Master switch on') }}</small></div>
</div>
<section class="panel editor-panel cg-ad-section"><h2>Direct sponsorship delivery</h2><p class="muted">A matching, enabled campaign has priority over the old ad unit in its placement. All-ads master and demo mode still apply.</p>
 <form method="post" action="{{ route('rapidcalc.admin.ads.partnerships.settings') }}">@csrf
  <input type="hidden" name="updated_at" value="{{ $settings->getRawOriginal('updated_at') }}">
  <input type="hidden" name="enabled" value="0">
  <label class="publish-switch"><input type="checkbox" name="enabled" value="1" @checked($sponsorshipEnabled)><span><strong>Enable direct sponsorships</strong><small>Off pauses all brand campaigns without changing legacy ad units.</small></span></label>
  <button class="button primary" type="submit">Save sponsorship settings</button>
 </form>
</section>
<section class="panel editor-panel cg-ad-section"><div class="cg-ad-section-head"><div><h2>Brands</h2><p class="muted">Disabling a brand pauses all of its campaigns.</p></div><a class="button button-small" href="{{ route('rapidcalc.admin.ads.partnerships.brands.create') }}">Add brand</a></div>
 @forelse($brands as $brand)
  <div class="cg-ad-row"><div><strong>{{ $brand->name }}</strong><small>{{ $brand->campaigns_count }} campaigns</small></div><span class="status-badge {{ $brand->enabled?'published':'draft' }}">{{ $brand->enabled?'Enabled':'Off' }}</span><a class="button button-small" href="{{ route('rapidcalc.admin.ads.partnerships.brands.edit',$brand) }}">Edit</a></div>
 @empty<p class="empty-state">No brands yet. Add your first partner to create a campaign.</p>@endforelse
</section>
<section class="panel editor-panel cg-ad-section"><div class="cg-ad-section-head"><div><h2>Campaigns</h2><p class="muted">Scheduled dates use UTC. Eligible does not guarantee delivery if a higher-priority campaign matches.</p></div><a class="button button-small" href="{{ route('rapidcalc.admin.ads.partnerships.campaigns.create') }}">Add campaign</a></div>
 @forelse($campaigns as $campaign)
  @php($state=\App\Support\CalculatorGroveSponsorships::state($campaign,(bool)$settings->enabled,$sponsorshipEnabled,$demo))
  <div class="cg-ad-row"><div><strong>{{ $campaign->name }}</strong><small>{{ $campaign->brand?->name }} · {{ $campaign->creative_type==='image'?'Image banner':'Sponsored card' }} · {{ count($campaign->placements??[]) }} placements</small><small>{{ $campaign->starts_on }} – {{ $campaign->ends_on }} UTC</small></div><span class="status-badge {{ $state==='Eligible'?'published':'draft' }}">{{ $state }}</span><a class="button button-small" href="{{ route('rapidcalc.admin.ads.partnerships.campaigns.edit',$campaign) }}">Edit</a></div>
 @empty<p class="empty-state">No campaigns. Nothing is delivered to the public by this manager yet.</p>@endforelse
 @if($campaigns->hasPages())<div class="cg-ad-actions"><span>Page {{ $campaigns->currentPage() }} of {{ $campaigns->lastPage() }}</span><div>@if($campaigns->previousPageUrl())<a class="button button-small" href="{{ $campaigns->previousPageUrl() }}">Previous</a>@endif @if($campaigns->nextPageUrl())<a class="button button-small" href="{{ $campaigns->nextPageUrl() }}">Next</a>@endif</div></div>@endif
</section>
@endsection
