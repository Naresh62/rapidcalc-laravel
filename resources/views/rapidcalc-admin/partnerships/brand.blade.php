@extends('rapidcalc-admin.layout')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-monetization-v166.css') }}?v=166">
<div class="page-heading"><div><span class="eyebrow">BRAND PARTNERSHIPS</span><h1>{{ $brand->exists?'Edit brand':'Add brand' }}</h1></div><a class="button" href="{{ route('rapidcalc.admin.ads.partnerships.index') }}">Back to partnerships</a></div>
<form method="post" action="{{ $brand->exists?route('rapidcalc.admin.ads.partnerships.brands.update',$brand):route('rapidcalc.admin.ads.partnerships.brands.store') }}">@csrf
 @if($brand->exists) @method('PUT') <input type="hidden" name="revision" value="{{ $brand->revision }}"> @endif
 <section class="panel editor-panel">
  <div class="field"><label for="cg-brand-name">Brand name</label><input id="cg-brand-name" name="name" required maxlength="120" value="{{ old('name',$brand->name) }}"></div>
  <div class="field"><label for="cg-brand-site">Website (HTTPS, optional)</label><input id="cg-brand-site" type="url" name="website" maxlength="2048" value="{{ old('website',$brand->website) }}"></div>
  <div class="field"><label for="cg-brand-contact">Private contact email (optional)</label><input id="cg-brand-contact" type="email" name="contact_email" maxlength="254" value="{{ old('contact_email',$brand->contact_email) }}"><small>Visible to the owner only. Never shown on public banners.</small></div>
  <input type="hidden" name="enabled" value="0">
  <label class="publish-switch"><input type="checkbox" name="enabled" value="1" @checked(old('enabled',$brand->enabled??false))><span><strong>Enable brand</strong><small>When off, all campaigns from this brand are paused.</small></span></label>
  <button class="button primary" type="submit">Save brand</button>
 </section>
</form>
@endsection
