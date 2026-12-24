@extends('rapidcalc-admin.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-monetization-v166.css') }}?v=166">
<div class="page-heading"><div><span class="eyebrow">BRAND PARTNERSHIPS</span><h1>{{ $campaign->exists?'Edit campaign':'Add campaign' }}</h1></div><a class="button" href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Back to partnerships</a></div>
@if($brands->isEmpty())
 <section class="panel editor-panel"><p>Add a brand before creating a campaign.</p><a class="button primary" href="{{ route('rapidcalc.admin.ads.partnerships.brands.create') }}">Add brand</a></section>
@else
<form method="post" enctype="multipart/form-data" action="{{ $campaign->exists?route('rapidcalc.admin.ads.partnerships.campaigns.update',$campaign):route('rapidcalc.admin.ads.partnerships.campaigns.store') }}">@csrf
 @if($campaign->exists) @method('PUT') <input type="hidden" name="revision" value="{{ $campaign->revision }}"> @endif
 <div class="cg-ad-form-grid">
  <div>
   <section class="panel editor-panel"><h2>Campaign details</h2>
    <div class="field"><label for="cg-campaign-brand">Brand</label><select id="cg-campaign-brand" name="brand_id" required><option value="">Select brand</option>@foreach($brands as $brand)<option value="{{ $brand->id }}" @selected((string)old('brand_id',$campaign->brand_id)===(string)$brand->id)>{{ $brand->name }}{{ $brand->enabled?'':' (off)' }}</option>@endforeach</select></div>
    <div class="field"><label for="cg-campaign-name">Internal name</label><input id="cg-campaign-name" name="name" maxlength="120" required value="{{ old('name',$campaign->name) }}"></div>
    <div class="field"><label for="cg-campaign-type">Creative type</label><select id="cg-campaign-type" name="creative_type"><option value="card" @selected(old('creative_type',$campaign->creative_type)==='card')>Sponsored text card</option><option value="image" @selected(old('creative_type',$campaign->creative_type)==='image')>Uploaded image banner</option></select></div>
    <div class="field"><label for="cg-campaign-headline">Headline</label><input id="cg-campaign-headline" name="headline" maxlength="160" required value="{{ old('headline',$campaign->headline) }}"><small>Shown on cards; internal label for image creative.</small></div>
    <div class="field"><label for="cg-campaign-desc">Card description (optional)</label><textarea id="cg-campaign-desc" name="description" rows="3" maxlength="300">{{ old('description',$campaign->description) }}</textarea></div>
    <div class="field"><label for="cg-campaign-cta">Card button label</label><input id="cg-campaign-cta" name="cta" maxlength="48" value="{{ old('cta',$campaign->cta??'Learn more') }}" required></div>
    <div class="field"><label for="cg-campaign-target">Destination (HTTPS)</label><input id="cg-campaign-target" name="target_url" type="url" maxlength="2048" value="{{ old('target_url',$campaign->target_url) }}" required><small>Public links are labelled Sponsored. No third-party tracking script is added.</small></div>
   </section>
   <section class="panel editor-panel cg-ad-section"><h2>Image banner creative</h2>
    <p class="muted">For image campaigns, upload a desktop banner and optionally a mobile variant. JPG, PNG, WebP and supported AVIF are re-encoded as WebP. Max 3 MB input, 3 megapixels. Uploads are public static assets; do not upload confidential files.</p>
    <div class="cg-ad-image-grid">
     <div class="cg-ad-image-card"><strong>Desktop</strong>@if(\App\Support\CalculatorGroveSponsorImages::validPath($campaign->desktop_image))<img src="{{ asset($campaign->desktop_image) }}" data-cg-saved-image alt="Saved desktop creative" loading="lazy" width="{{ (int)$campaign->desktop_width }}" height="{{ (int)$campaign->desktop_height }}">@else<div class="cg-ad-image-placeholder">970 × 90 / 728 × 90</div>@endif<div class="field"><label for="cg-desktop-upload">Upload or replace desktop banner</label><input id="cg-desktop-upload" data-cg-preview-input name="desktop_upload" type="file" accept="image/jpeg,image/png,image/webp,image/avif"></div></div>
     <div class="cg-ad-image-card"><strong>Mobile (optional)</strong>@if(\App\Support\CalculatorGroveSponsorImages::validPath($campaign->mobile_image))<img src="{{ asset($campaign->mobile_image) }}" data-cg-saved-image alt="Saved mobile creative" loading="lazy" width="{{ (int)$campaign->mobile_width }}" height="{{ (int)$campaign->mobile_height }}">@else<div class="cg-ad-image-placeholder">320 × 100 / 320 × 50</div>@endif<div class="field"><label for="cg-mobile-upload">Upload or replace mobile banner</label><input id="cg-mobile-upload" data-cg-preview-input name="mobile_upload" type="file" accept="image/jpeg,image/png,image/webp,image/avif"></div>@if($campaign->mobile_image)<label class="cg-ad-check"><input type="checkbox" name="remove_mobile" value="1"> Remove mobile variant</label>@endif</div>
    </div>
    <div class="field"><label for="cg-campaign-alt">Image alternative text (required for images)</label><input id="cg-campaign-alt" name="image_alt" maxlength="200" value="{{ old('image_alt',$campaign->image_alt) }}"></div>
   </section>
  </div>
  <aside>
   <section class="panel editor-panel"><h2>Placements</h2><p class="muted">Select one or more. Content placements require at least four article sections.</p>
    @foreach(\App\Support\CalculatorGroveSponsorships::PLACEMENTS as $key=>$label)
     <label class="cg-ad-check"><input type="checkbox" name="placements[]" value="{{ $key }}" @checked(in_array($key,(array)old('placements',$campaign->placements??[]),true))><span>{{ $label }}</span></label>
    @endforeach
    <div class="field"><label for="cg-campaign-scope">Target scope</label><select id="cg-campaign-scope" name="scope_type">@foreach(['all'=>'All selected placements','category'=>'One category and its calculators','calculator'=>'One calculator','blog'=>'One blog article','guide'=>'One guide'] as $key=>$label)<option value="{{ $key }}" @selected(old('scope_type',$campaign->scope_type??'all')===$key)>{{ $label }}</option>@endforeach</select></div>
    <div class="field"><label for="cg-campaign-scope-value">Category key or published slug</label><input id="cg-campaign-scope-value" name="scope_value" maxlength="180" value="{{ old('scope_value',$campaign->scope_value) }}" placeholder="finance or loan-calculator"><small>Leave blank for all. Category keys: {{ implode(', ',array_keys(\App\Support\RapidCalcSilos::CATEGORIES)) }}.</small></div>
    <div class="field"><label for="cg-campaign-devices">Devices</label><select id="cg-campaign-devices" name="devices">@foreach(['both'=>'All devices','desktop'=>'Desktop only','mobile'=>'Mobile only'] as $key=>$label)<option value="{{ $key }}" @selected(old('devices',$campaign->devices??'both')===$key)>{{ $label }}</option>@endforeach</select><small>A single-device campaign hides the placement on the other device; it does not stack a fallback ad there.</small></div>
   </section>
   <section class="panel editor-panel cg-ad-section"><h2>Schedule &amp; delivery</h2>
    <div class="field"><label for="cg-campaign-start">Start date (UTC)</label><input id="cg-campaign-start" name="starts_on" type="date" required value="{{ old('starts_on',$campaign->starts_on??now('UTC')->toDateString()) }}"></div>
    <div class="field"><label for="cg-campaign-end">End date (UTC, inclusive)</label><input id="cg-campaign-end" name="ends_on" type="date" required value="{{ old('ends_on',$campaign->ends_on??now('UTC')->addDays(30)->toDateString()) }}"></div>
    <div class="field"><label for="cg-campaign-priority">Priority (0–100)</label><input id="cg-campaign-priority" name="priority" min="0" max="100" type="number" required value="{{ old('priority',$campaign->priority??10) }}"><small>Higher priority wins. Ties use the oldest campaign.</small></div>
    <input type="hidden" name="enabled" value="0">
    <label class="publish-switch"><input type="checkbox" name="enabled" value="1" @checked(old('enabled',$campaign->enabled??false))><span><strong>Enable campaign</strong><small>Brand, schedule and both delivery switches must be active.</small></span></label>
   </section>
  </aside>
 </div>
 <div class="savebar"><span>Save disabled to prepare a campaign without public delivery.</span><div><a class="button" href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Cancel</a><button class="button primary" type="submit">Save campaign</button></div></div>
</form>
<script defer src="{{ asset('assets/js/calculatorgrove-campaign-v166.js') }}?v=166"></script>
@endif
@endsection
