@extends('layouts.rapidcalc')
<?php
$seoTitle=$calculator['seo_title'];
$seoDescription=$calculator['seo_description'];
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guide.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guide.css')) }}">
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'WebApplication','name'=>$calculator['title'],'url'=>$calculator['public_url'],'applicationCategory'=>'UtilitiesApplication','operatingSystem'=>'Any','description'=>str_ireplace('RapidCalc','CalculatorGrove',$calculator['seo_description'] ?? ''),'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<section class="calculator-page shell">
 @include('components.rapidcalc-breadcrumb')
 <div class="page-head"><span class="eyebrow">{{ strtoupper($calculator['category']) }} • INTERACTIVE CALCULATOR</span><h1>{{ $calculator['title'] }}</h1><p>{{ $calculator['description'] }}</p></div>
 <div class="calculator-grid" id="calculator-tool" data-engine="{{ $calculator['engine'] }}" @if(($calculator['engine'] ?? null) === 'payraise') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'vat') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'loanamount') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'electricity') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'loan-comparison') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'debt-to-income') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'unit-price') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'salary') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'tip') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'discount') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'irr') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'npv') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'payback-period') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'inflation') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'simple-interest') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'sales-tax') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'profit-margin') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'break-even') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'roi') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'cagr') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'rent-vs-buy') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'credit-card-payoff') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'savings-goal') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'loan-payoff') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'auto-loan') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'retirement-growth') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'sip-growth') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'loan') data-currency-mode="global" @endif @if(($calculator['engine'] ?? null) === 'mortgage') data-currency-mode="global" @endif>
  <section class="input-panel" aria-label="Calculator inputs"><h2>Calculation inputs</h2>
   <form class="input-body" id="calculator-inputs">
    @include('calculators.inputs')
    <p class="field-note">{{ $definition['hint'] }}</p>
    <div class="button-row"><button type="reset" class="subtle-button">Reset</button></div>
   </form>
  </section>
  @include('calculators.results')
 </div>
 @include('components.rapidcalc-ad',['placement'=>'calculator_after'])
 @include('calculators.guide')
 @include('components.rapidcalc-related-silo')
 @include('calculators.related-guides')
</section>
@if(file_exists(public_path('build/rapidcalc/manifest.json')))
 @vite('resources/js/calculators/calculator-ui.js','build/rapidcalc')
@else
 <script type="module" src="{{ asset('assets/js/shared/calculator-ui.js') }}"></script>
@endif
@endsection
