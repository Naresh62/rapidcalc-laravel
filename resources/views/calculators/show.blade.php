@extends('layouts.rapidcalc')
<?php
$seoTitle=$calculator['seo_title'];
$seoDescription=$calculator['seo_description'];
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guide.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guide.css')) }}">
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'WebApplication','name'=>$calculator['title'],'url'=>$calculator['public_url'],'applicationCategory'=>'UtilitiesApplication','operatingSystem'=>'Any','description'=>$calculator['seo_description'],'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<section class="calculator-page shell">
 <p class="breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / {{ ucfirst($calculator['category']) }} / {{ $calculator['title'] }}</p>
 <div class="page-head"><span class="eyebrow">{{ strtoupper($calculator['category']) }} • INTERACTIVE CALCULATOR</span><h1>{{ $calculator['title'] }}</h1><p>{{ $calculator['description'] }}</p></div>
 <div class="calculator-grid" id="calculator-tool" data-engine="{{ $calculator['engine'] }}">
  <section class="input-panel" aria-label="Calculator inputs"><h2>Calculation inputs</h2>
   <form class="input-body" id="calculator-inputs">
    @include('calculators.inputs')
    <p class="field-note">{{ $definition['hint'] }}</p>
    <div class="button-row"><button type="reset" class="subtle-button">Reset</button></div>
   </form>
  </section>
  @include('calculators.results')
 </div>
 @include('calculators.guide')
 @include('calculators.related-guides')
</section>
@if(file_exists(public_path('build/rapidcalc/manifest.json')))
 @vite('resources/js/calculators/calculator-ui.js','build/rapidcalc')
@else
 <script type="module" src="{{ asset('assets/js/shared/calculator-ui.js') }}"></script>
@endif
@endsection
