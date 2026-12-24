@extends('rapidcalc-admin.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-monetization-v166.css') }}?v=166">
<div class="page-heading"><div><span class="eyebrow">MONETIZATION</span><h1>Ads & placements</h1><p class="muted">Manage AdSense, network ads, direct image URLs and sponsorship placements.</p></div><a class="button primary" href="{{ route('rapidcalc.admin.ads.create') }}">＋ Add placement</a></div>
{{-- RapidCalc admin demo control V190 --}}
@php($rcDemo190=\App\Support\RapidCalcDemoAds190::snapshot())
<nav class="cg-ad-tabs" aria-label="Monetization"><a aria-current="page" href="{{ route('rapidcalc.admin.ads.index') }}">Ads &amp; placements</a><a href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Brand partnerships</a></nav>
<div class="cg-ad-stats">
 <div class="panel cg-ad-stat"><span>All-ads master switch</span><strong>{{ $settings->enabled?'On':'Off' }}</strong><small>{{ $rcDemo190['enabled']?'Demo ads override managed delivery':'Live managed delivery' }}</small></div>
 <div class="panel cg-ad-stat"><span>Enabled ad units</span><strong>{{ $ads->where('enabled',true)->count() }} / {{ count(\App\Support\RapidCalcAds::PLACEMENTS) }}</strong><small>One network unit per placement</small></div>
 <div class="panel cg-ad-stat"><span>Direct sponsorships</span><strong>{{ ($settings->sponsorships_enabled??false)?'On':'Off' }}</strong><a class="button button-small" href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Manage campaigns</a></div>
</div>
<section class="panel editor-panel" style="margin-bottom:20px">
 <h2>Demo ad preview <span class="status-badge {{ $rcDemo190['enabled']?'published':'draft' }}">{{ $rcDemo190['enabled']?'On':'Off' }}</span></h2>
 <p class="field-help">Preview sample ad spaces across public pages. While demo is on, real managed ad units are hidden.</p>
 @if(!$rcDemo190['available'])<p role="alert">Demo controls are unavailable. Check the server storage permissions.</p>@endif
 <form method="post" action="{{ route('rapidcalc.admin.ads.demo') }}">
  @csrf
  <input type="hidden" name="version" value="{{ $rcDemo190['version'] }}">
  <input type="hidden" name="enabled" value="0">
  <label class="publish-switch" for="rc-demo-enabled190"><input id="rc-demo-enabled190" type="checkbox" name="enabled" value="1" @checked($rcDemo190['enabled']) @disabled(!$rcDemo190['available'])><span><strong>Show demo advertisements</strong><small>Turn off and save to remove the demo boxes. Your saved ad-unit settings remain unchanged.</small></span></label>
  <button class="button primary" type="submit" @disabled(!$rcDemo190['available'])>Save demo mode</button>
  <a class="button" href="{{ route('rapidcalc.home') }}" target="_blank" rel="noopener">View website</a>
 </form>
</section>

<section class="panel editor-panel"><h2>Site-wide settings</h2><form method="post" action="{{ route('rapidcalc.admin.ads.settings') }}">@csrf<input type="hidden" name="updated_at" value="{{ $settings->getRawOriginal('updated_at') }}"><label class="publish-switch"><input type="checkbox" name="enabled" value="1" @checked($settings->enabled)><span><strong>Enable ads site-wide</strong><small>Off removes all managed network ads and brand campaigns. Demo mode is controlled separately.</small></span></label><div class="field"><label for="publisher">AdSense publisher ID</label><input id="publisher" name="publisher_id" placeholder="ca-pub-1234567890123456" value="{{ old('publisher_id',$settings->publisher_id) }}"><small>Used by managed AdSense units. Saving a valid ID also adds the non-executing google-adsense-account verification meta tag to public HTML, even when ads are off. Configure ads.txt and consent separately.</small></div><div class="field"><label for="consent-mode">Script activation</label><select id="consent-mode" name="consent_mode"><option value="event" @selected($settings->consent_mode==='event')>Wait for site consent event (default)</option><option value="provider" @selected($settings->consent_mode==='provider')>Provider/CMP manages consent — configured units only</option><option value="provider_head" @selected($settings->consent_mode==='provider_head')>Site-wide AdSense head script — provider/CMP ready</option></select><small>Event mode requires your CMP to dispatch rapidcalc:ads-consent with detail.granted=true after permission. Site-wide head mode adds the asynchronous Google script to eligible indexable public calculator, category, blog, guide and home pages, even without a manual unit. It can enable Auto ads if configured in AdSense. It is blocked when demo or master-off is active. This patch does not install or verify a CMP. Direct image banners do not execute scripts.</small></div><label class="publish-switch"><input type="checkbox" name="consent_ready" value="1"><span><strong>My provider/CMP configuration is ready</strong><small>Required each time you save either Provider/CMP mode. Select only after consent setup is ready.</small></span></label><button type="submit" class="button primary">Save ad settings</button></form></section>
<section class="panel editor-panel cg-ad-section"><h2>Placement inventory</h2><p class="field-help">One network unit per position. An eligible direct campaign takes priority. Short articles do not show in-content placements. Ads are suppressed for logged-in administrators and private previews.</p>
<div class="cg-ad-placement-grid">
 @foreach(\App\Support\RapidCalcAds::PLACEMENTS as $key=>$label)
  @php($ad=$ads->firstWhere('placement',$key))
  <article class="cg-ad-placement-item"><strong>{{ $label }}</strong>
   @if($ad)
    <p class="muted">{{ $ad->name }} · {{ ucfirst($ad->provider) }} · {{ $ad->devices }}<br>Desktop {{ $ad->desktop_height }} px · Mobile {{ $ad->mobile_height }} px</p>
    <span class="status-badge {{ $ad->enabled?'published':'draft' }}">{{ $ad->enabled?'Enabled':'Off' }}</span>
    <div class="cg-ad-placement-status"><a class="button button-small" href="{{ route('rapidcalc.admin.ads.edit',$ad) }}">Edit</a><form method="post" action="{{ route('rapidcalc.admin.ads.destroy',$ad) }}" data-ad-delete>@csrf @method('DELETE')<input type="hidden" name="updated_at" value="{{ $ad->getRawOriginal('updated_at') }}"><button class="button button-small" type="submit">Remove</button></form></div>
   @else
    <p class="muted">No network unit configured.</p><a class="button button-small" href="{{ route('rapidcalc.admin.ads.create',['placement'=>$key]) }}">Add placement</a>
   @endif
  </article>
 @endforeach
</div>
</section>
@endsection
