<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
{{-- RapidCalc Page Assets V177 --}}
@php
$rcAssetHome177 = request()->is('/');
$rcAssetCalculator177 = isset($calculator) && is_array($calculator);
$rcAssetEngine177 = $calculator['engine'] ?? '';
$rcAssetGuide177 = request()->is('guides', 'guides/*');
$rcAssetSupport177 = request()->is('contact-us', 'report-a-bug');
$rcAssetAds177 = false;
if (!\App\Support\RapidCalcDemoAds190::enabled() && class_exists(\App\Support\RapidCalcAds::class) && method_exists(\App\Support\RapidCalcAds::class, 'slot')) {
    $rcPlacements177 = $rcAssetHome177 ? ['home_top','home_after'] : ($rcAssetCalculator177 ? ['calculator_after','calculator_content'] : ($rcAssetGuide177 ? ['guide_content'] : (request()->routeIs('calculatorgrove.blog.show') ? ['blog_content'] : (request()->routeIs('rapidcalc.category','rapidcalc.subcategory') ? ['category_content'] : []))));
    foreach ($rcPlacements177 as $rcPlacement177) {
        if (\App\Support\RapidCalcAds::slot($rcPlacement177)) { $rcAssetAds177 = true; break; }
    }
}
@endphp

{{-- CalculatorGrove AdSense connection V169 --}}
@php
    $cgAdsPublisher169 = \App\Support\RapidCalcAds::headPublisherId();
    $cgAdsSettings169 = \App\Support\RapidCalcAds::settings();
    $cgAdsPage169 = $rcAssetHome177 || $rcAssetCalculator177 || request()->routeIs('rapidcalc.category','rapidcalc.subcategory','calculatorgrove.blog.*','rapidcalc.guides.*');
@endphp
@if($cgAdsPublisher169)
<meta name="google-adsense-account" content="{{ $cgAdsPublisher169 }}">
@if($cgAdsPage169 && config('rapidcalc_admin.indexable') && empty($forceNoindex) && !\App\Support\RapidCalcDemoAds190::enabled() && $cgAdsSettings169?->consent_mode === 'provider_head')
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $cgAdsPublisher169 }}" crossorigin="anonymous"></script>
@endif
@endif

<!-- RapidCalc preferences boot V14 -->
@include('layouts.rapidcalc-theme-boot183')
<!-- /RapidCalc preferences boot V14 -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0e5745">
  <title>{{ str_ireplace('RapidCalc', 'CalculatorGrove', $seoTitle ?? 'Free Online Calculators & Converters | CalculatorGrove') }}</title>
  <meta name="description" content="{{ str_ireplace('RapidCalc', 'CalculatorGrove', $seoDescription ?? 'Explore 500 free online calculators and converters for math, finance, health, science and everyday life. Get instant results, formulas and step-by-step examples.') }}">
  <link rel="canonical" href="{{ $canonicalUrl ?? $calculator['public_url'] ?? url(request()->path()) }}">
  {{-- CalculatorGrove brand assets V143 --}}
  <link rel="icon" href="{{ asset('favicon.ico') }}?v=cg143" sizes="16x16 32x32 48x48">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/brand/calculatorgrove-favicon.svg') }}" sizes="any">
  <link rel="apple-touch-icon" href="{{ asset('assets/brand/calculatorgrove-apple-touch-icon.png') }}" sizes="180x180">
{{-- Start the two above-fold Poppins weights before waiting for CSS discovery. --}}
@foreach(['poppins-400-ac4d4ba780.woff2','poppins-700-2de3148ae2.woff2'] as $rcFont183)
@if(is_file(public_path('assets/fonts/poppins/'.$rcFont183)))
<link rel="preload" href="{{ asset('assets/fonts/poppins/'.$rcFont183) }}" as="font" type="font/woff2" crossorigin>
@endif
@endforeach
{{-- RapidCalc page CSS collection V183 --}}
@php ob_start(); @endphp
  @include('layouts.rapidcalc-style')
  {{-- This is private staging until production migration; do not index it. --}}
  <meta name="robots" content="{{ config('rapidcalc_admin.indexable') && empty($forceNoindex) && !request()->is('admin*') ? 'index,follow' : 'noindex,nofollow' }}">
  @stack('structured-data')
<!-- RapidCalc experience V5 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-experience.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-experience.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-experience.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-experience.js')) }}"></script>
<!-- /RapidCalc experience V5 -->
<!-- RapidCalc existing calculators V6 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-existing-v6.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-existing-v6.css')) }}">
<!-- /RapidCalc existing calculators V6 -->
<!-- RapidCalc compact forms V6.1 -->
{{-- V177 scope: assets/css/rapidcalc-compact.css --}}
@if($rcAssetCalculator177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compact.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-compact.css')) }}">
@endif
<!-- /RapidCalc compact forms V6.1 -->
<!-- RapidCalc Age V7 -->
{{-- V177 scope: assets/css/rapidcalc-age.css --}}
@if($rcAssetEngine177 === 'age')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-age.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-age.css')) }}">
@endif
<!-- /RapidCalc Age V7 -->
<!-- RapidCalc headings V7.1 -->
{{-- V177 scope: assets/css/rapidcalc-headings.css --}}
@if(($rcAssetCalculator177 || $rcAssetGuide177))
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-headings.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-headings.css')) }}">
@endif
<!-- /RapidCalc headings V7.1 -->
<!-- RapidCalc Date Difference V8 -->
{{-- V177 scope: assets/css/rapidcalc-date-difference.css --}}
@if($rcAssetEngine177 === 'date-difference')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-date-difference.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-date-difference.css')) }}">
@endif
<!-- /RapidCalc Date Difference V8 -->
<!-- RapidCalc Volume Visual V9 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'volume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-volume-visual.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-volume-visual.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/volume-visual.js') }}?v={{ filemtime(public_path('assets/js/visuals/volume-visual.js')) }}"></script>
@endif
<!-- /RapidCalc Volume Visual V9 -->
<!-- RapidCalc Area V10 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'area')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-area.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-area.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/area-visual.js') }}?v={{ filemtime(public_path('assets/js/visuals/area-visual.js')) }}"></script>
@endif
<!-- /RapidCalc Area V10 -->
<!-- RapidCalc Perimeter V11 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'perimeter')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-perimeter.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-perimeter.css')) ? filemtime(public_path('assets/css/rapidcalc-perimeter.css')) : '11') }}">
<script type="module" src="{{ asset('assets/js/visuals/perimeter-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/perimeter-visual.js')) ? filemtime(public_path('assets/js/visuals/perimeter-visual.js')) : '11') }}"></script>
@endif
<!-- /RapidCalc Perimeter V11 -->
<!-- RapidCalc Pythagorean V12 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pythagorean')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pythagorean.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pythagorean.css')) ? filemtime(public_path('assets/css/rapidcalc-pythagorean.css')) : '12') }}">
<script type="module" src="{{ asset('assets/js/visuals/pythagorean-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pythagorean-visual.js')) ? filemtime(public_path('assets/js/visuals/pythagorean-visual.js')) : '12') }}"></script>
@endif
<!-- /RapidCalc Pythagorean V12 -->
<!-- RapidCalc Compound V13 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'compound')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compound.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-compound.css')) ? filemtime(public_path('assets/css/rapidcalc-compound.css')) : '13') }}">
<script type="module" src="{{ asset('assets/js/visuals/compound-visual.js') }}?v=calculatorgrove-142"></script>
@endif
<!-- /RapidCalc Compound V13 -->
<!-- RapidCalc preferences assets V14 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-preferences.css') }}?v={{ is_file(public_path('assets/css/rapidcalc-preferences.css')) ? filemtime(public_path('assets/css/rapidcalc-preferences.css')) : '14' }}">
<script type="module" src="{{ asset('assets/js/preferences/preferences.js') }}?v=188"></script>
<!-- /RapidCalc preferences assets V14 -->
<!-- RapidCalc mobile menu V14.1 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mobile-menu.css') }}?v=calculatorgrove-142">
<script type="module" src="{{ asset('assets/js/preferences/mobile-menu.js') }}?v=165"></script>
<!-- /RapidCalc mobile menu V14.1 -->
<!-- RapidCalc Loan V15 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loan')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loan.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-loan.css')) ? filemtime(public_path('assets/css/rapidcalc-loan.css')) : '15') }}">
<script type="module" src="{{ asset('assets/js/visuals/loan-visual.js') }}?v=calculatorgrove-142"></script>
@endif
<!-- /RapidCalc Loan V15 -->
<!-- RapidCalc Loan Donut V15.1 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loan')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loan-donut.css') }}?v=calculatorgrove-142">
<script type="module" src="{{ asset('assets/js/visuals/loan-donut.js') }}?v=calculatorgrove-142"></script>
@endif
<!-- /RapidCalc Loan Donut V15.1 -->
<!-- RapidCalc Currency Symbols V15.2 -->
<style>
#rc-global-currency{min-width:108px}
#calculator-tool .result-primary>strong{font-size:clamp(1.6rem,3.2vw,2.8rem);font-variant-numeric:tabular-nums;overflow-wrap:anywhere;line-height:1.2}
</style>
<!-- /RapidCalc Currency Symbols V15.2 -->
<!-- RapidCalc Result Layouts V15.3 -->
{{-- V177 scope: assets/css/rapidcalc-result-layouts.css --}}
@if($rcAssetCalculator177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-result-layouts.css') }}?v=calculatorgrove-142">
@endif
<!-- /RapidCalc Result Layouts V15.3 -->
<!-- RapidCalc Typography V15.4 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-typography.css') }}?v=calculatorgrove-142">
<!-- /RapidCalc Typography V15.4 -->
<!-- RapidCalc Mobile Spacing V15.5 -->
{{-- V177 scope: assets/css/rapidcalc-mobile-spacing.css --}}
@if($rcAssetHome177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mobile-spacing.css') }}?v=calculatorgrove-142">
@endif
<!-- /RapidCalc Mobile Spacing V15.5 -->
<!-- RapidCalc Mortgage V16 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'mortgage')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mortgage.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-mortgage.css')) ? filemtime(public_path('assets/css/rapidcalc-mortgage.css')) : '16') }}">
<script type="module" src="{{ asset('assets/js/visuals/mortgage-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/mortgage-visual.js')) ? filemtime(public_path('assets/js/visuals/mortgage-visual.js')) : '16') }}"></script>
@endif
<!-- /RapidCalc Mortgage V16 -->
<!-- RapidCalc Directory Spacing V15.6 -->
{{-- V177 scope: assets/css/rapidcalc-directory-spacing.css --}}
@if(($rcAssetHome177 || $rcAssetGuide177))
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-directory-spacing.css') }}?v=calculatorgrove-142">
@endif
<!-- /RapidCalc Directory Spacing V15.6 -->
<!-- RapidCalc SIP V17 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sip-growth')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sip-growth.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sip-growth.css')) ? filemtime(public_path('assets/css/rapidcalc-sip-growth.css')) : '17') }}">
<script type="module" src="{{ asset('assets/js/visuals/sip-growth-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sip-growth-visual.js')) ? filemtime(public_path('assets/js/visuals/sip-growth-visual.js')) : '17') }}"></script>
@endif
<!-- /RapidCalc SIP V17 -->
<!-- RapidCalc Home Upgrade V15.7 -->
{{-- V177 scope: assets/css/rapidcalc-home-upgrade.css --}}
@if($rcAssetHome177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-home-upgrade.css') }}?v=calculatorgrove-142">
@endif
<!-- /RapidCalc Home Upgrade V15.7 -->
<!-- RapidCalc Retirement V18 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'retirement-growth')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-retirement-growth.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-retirement-growth.css')) ? filemtime(public_path('assets/css/rapidcalc-retirement-growth.css')) : '18') }}">
<script type="module" src="{{ asset('assets/js/visuals/retirement-growth-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/retirement-growth-visual.js')) ? filemtime(public_path('assets/js/visuals/retirement-growth-visual.js')) : '18') }}"></script>
@endif
<!-- /RapidCalc Retirement V18 -->
<!-- RapidCalc Auto Loan V19 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'auto-loan')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-auto-loan.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-auto-loan.css')) ? filemtime(public_path('assets/css/rapidcalc-auto-loan.css')) : '19') }}">
<script type="module" src="{{ asset('assets/js/visuals/auto-loan-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/auto-loan-visual.js')) ? filemtime(public_path('assets/js/visuals/auto-loan-visual.js')) : '19') }}"></script>
@endif
<!-- /RapidCalc Auto Loan V19 -->
<!-- RapidCalc Loan Payoff V20 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loan-payoff')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loan-payoff.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-loan-payoff.css')) ? filemtime(public_path('assets/css/rapidcalc-loan-payoff.css')) : '20') }}">
<script type="module" src="{{ asset('assets/js/visuals/loan-payoff-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/loan-payoff-visual.js')) ? filemtime(public_path('assets/js/visuals/loan-payoff-visual.js')) : '20') }}"></script>
@endif
<!-- /RapidCalc Loan Payoff V20 -->
<!-- RapidCalc Savings Goal V21 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'savings-goal')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-savings-goal.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-savings-goal.css')) ? filemtime(public_path('assets/css/rapidcalc-savings-goal.css')) : '21') }}">
<script type="module" src="{{ asset('assets/js/visuals/savings-goal-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/savings-goal-visual.js')) ? filemtime(public_path('assets/js/visuals/savings-goal-visual.js')) : '21') }}"></script>
@endif
<!-- /RapidCalc Savings Goal V21 -->
<!-- RapidCalc Credit Card Payoff V22 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'credit-card-payoff')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-credit-card-payoff.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-credit-card-payoff.css')) ? filemtime(public_path('assets/css/rapidcalc-credit-card-payoff.css')) : '22') }}">
<script type="module" src="{{ asset('assets/js/visuals/credit-card-payoff-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/credit-card-payoff-visual.js')) ? filemtime(public_path('assets/js/visuals/credit-card-payoff-visual.js')) : '22') }}"></script>
@endif
<!-- /RapidCalc Credit Card Payoff V22 -->
<!-- RapidCalc Rent vs Buy V23 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rent-vs-buy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rent-vs-buy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rent-vs-buy.css')) ? filemtime(public_path('assets/css/rapidcalc-rent-vs-buy.css')) : '23') }}">
<script type="module" src="{{ asset('assets/js/visuals/rent-vs-buy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rent-vs-buy-visual.js')) ? filemtime(public_path('assets/js/visuals/rent-vs-buy-visual.js')) : '23') }}"></script>
@endif
<!-- /RapidCalc Rent vs Buy V23 -->
<!-- RapidCalc CAGR V24 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cagr')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cagr.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cagr.css')) ? filemtime(public_path('assets/css/rapidcalc-cagr.css')) : '24') }}">
<script type="module" src="{{ asset('assets/js/visuals/cagr-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cagr-visual.js')) ? filemtime(public_path('assets/js/visuals/cagr-visual.js')) : '24') }}"></script>
@endif
<!-- /RapidCalc CAGR V24 -->
<!-- RapidCalc ROI V25 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'roi')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-roi.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-roi.css')) ? filemtime(public_path('assets/css/rapidcalc-roi.css')) : '25') }}">
<script type="module" src="{{ asset('assets/js/visuals/roi-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/roi-visual.js')) ? filemtime(public_path('assets/js/visuals/roi-visual.js')) : '25') }}"></script>
@endif
<!-- /RapidCalc ROI V25 -->
<!-- RapidCalc Break-Even V26 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'break-even')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-break-even.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-break-even.css')) ? filemtime(public_path('assets/css/rapidcalc-break-even.css')) : '26') }}">
<script type="module" src="{{ asset('assets/js/visuals/break-even-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/break-even-visual.js')) ? filemtime(public_path('assets/js/visuals/break-even-visual.js')) : '26') }}"></script>
@endif
<!-- /RapidCalc Break-Even V26 -->
<!-- RapidCalc Profit Margin V27 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'profit-margin')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-profit-margin.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-profit-margin.css')) ? filemtime(public_path('assets/css/rapidcalc-profit-margin.css')) : '27') }}">
<script type="module" src="{{ asset('assets/js/visuals/profit-margin-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/profit-margin-visual.js')) ? filemtime(public_path('assets/js/visuals/profit-margin-visual.js')) : '27') }}"></script>
@endif
<!-- /RapidCalc Profit Margin V27 -->
<!-- RapidCalc Category Menu V16.0 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-category-menu.css') }}?v=calculatorgrove-142">
<!-- /RapidCalc Category Menu V16.0 -->
<!-- RapidCalc Sales Tax V28 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sales-tax')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sales-tax.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sales-tax.css')) ? filemtime(public_path('assets/css/rapidcalc-sales-tax.css')) : '28') }}">
<script type="module" src="{{ asset('assets/js/visuals/sales-tax-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sales-tax-visual.js')) ? filemtime(public_path('assets/js/visuals/sales-tax-visual.js')) : '28') }}"></script>
@endif
<!-- /RapidCalc Sales Tax V28 -->
<!-- RapidCalc Simple Interest V29 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'simple-interest')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-simple-interest.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-simple-interest.css')) ? filemtime(public_path('assets/css/rapidcalc-simple-interest.css')) : '29') }}">
<script type="module" src="{{ asset('assets/js/visuals/simple-interest-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/simple-interest-visual.js')) ? filemtime(public_path('assets/js/visuals/simple-interest-visual.js')) : '29') }}"></script>
@endif
<!-- /RapidCalc Simple Interest V29 -->
<!-- RapidCalc Compact Preferences V16.1 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compact-preferences.css') }}?v=calculatorgrove-142">
<script type="module" src="{{ asset('assets/js/preferences/compact-preferences.js') }}?v=1611"></script>
<!-- /RapidCalc Compact Preferences V16.1 -->
<!-- RapidCalc Inflation V30 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'inflation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-inflation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-inflation.css')) ? filemtime(public_path('assets/css/rapidcalc-inflation.css')) : '30') }}">
<script type="module" src="{{ asset('assets/js/visuals/inflation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/inflation-visual.js')) ? filemtime(public_path('assets/js/visuals/inflation-visual.js')) : '30') }}"></script>
@endif
<!-- /RapidCalc Inflation V30 -->
<!-- RapidCalc APY V31 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'apy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-apy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-apy.css')) ? filemtime(public_path('assets/css/rapidcalc-apy.css')) : '31') }}">
<script type="module" src="{{ asset('assets/js/visuals/apy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/apy-visual.js')) ? filemtime(public_path('assets/js/visuals/apy-visual.js')) : '31') }}"></script>
@endif
<!-- /RapidCalc APY V31 -->
<!-- RapidCalc Preference Alignment V16.1.2 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-preference-alignment.css') }}?v=calculatorgrove-142">
<!-- /RapidCalc Preference Alignment V16.1.2 -->
<!-- RapidCalc Payback V32 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'payback-period')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-payback-period.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-payback-period.css')) ? filemtime(public_path('assets/css/rapidcalc-payback-period.css')) : '32') }}">
<script type="module" src="{{ asset('assets/js/visuals/payback-period-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/payback-period-visual.js')) ? filemtime(public_path('assets/js/visuals/payback-period-visual.js')) : '32') }}"></script>
@endif
<!-- /RapidCalc Payback V32 -->
<!-- RapidCalc Ads V16.2 -->
{{-- V177 scope: assets/css/rapidcalc-ads.css --}}
@if($rcAssetAds177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-ads.css') }}?v=166">
@endif
{{-- V177 scope: assets/js/rapidcalc-ads.js --}}
@if($rcAssetAds177)
<script type="module" src="{{ asset('assets/js/rapidcalc-ads.js') }}?v=162"></script>
@endif
<!-- RapidCalc NPV V33 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'npv')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-npv.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-npv.css')) ? filemtime(public_path('assets/css/rapidcalc-npv.css')) : '33') }}">
<script type="module" src="{{ asset('assets/js/visuals/npv-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/npv-visual.js')) ? filemtime(public_path('assets/js/visuals/npv-visual.js')) : '33') }}"></script>
@endif
<!-- /RapidCalc NPV V33 -->
<!-- RapidCalc IRR V34 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'irr')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-irr.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-irr.css')) ? filemtime(public_path('assets/css/rapidcalc-irr.css')) : '34') }}">
<script type="module" src="{{ asset('assets/js/visuals/irr-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/irr-visual.js')) ? filemtime(public_path('assets/js/visuals/irr-visual.js')) : '34') }}"></script>
@endif
<!-- /RapidCalc IRR V34 -->
<!-- RapidCalc Discount V35 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'discount')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-discount.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-discount.css')) ? filemtime(public_path('assets/css/rapidcalc-discount.css')) : '35') }}">
<script type="module" src="{{ asset('assets/js/visuals/discount-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/discount-visual.js')) ? filemtime(public_path('assets/js/visuals/discount-visual.js')) : '35') }}"></script>
@endif
<!-- /RapidCalc Discount V35 -->
<!-- RapidCalc Tip V36 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'tip')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-tip.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-tip.css')) ? filemtime(public_path('assets/css/rapidcalc-tip.css')) : '36') }}">
<script type="module" src="{{ asset('assets/js/visuals/tip-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/tip-visual.js')) ? filemtime(public_path('assets/js/visuals/tip-visual.js')) : '36') }}"></script>
@endif
<!-- /RapidCalc Tip V36 -->
<!-- RapidCalc Salary V37 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'salary')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-salary.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-salary.css')) ? filemtime(public_path('assets/css/rapidcalc-salary.css')) : '37') }}">
<script type="module" src="{{ asset('assets/js/visuals/salary-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/salary-visual.js')) ? filemtime(public_path('assets/js/visuals/salary-visual.js')) : '37') }}"></script>
@endif
<!-- /RapidCalc Salary V37 -->
<!-- RapidCalc UnitPrice V38 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'unit-price')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-unit-price.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-unit-price.css')) ? filemtime(public_path('assets/css/rapidcalc-unit-price.css')) : '38') }}">
<script type="module" src="{{ asset('assets/js/visuals/unit-price-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/unit-price-visual.js')) ? filemtime(public_path('assets/js/visuals/unit-price-visual.js')) : '38') }}"></script>
@endif
<!-- /RapidCalc UnitPrice V38 -->
<!-- RapidCalc PercentageChange V39 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'percentage-change')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-percentage-change.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-percentage-change.css')) ? filemtime(public_path('assets/css/rapidcalc-percentage-change.css')) : '39') }}">
<script type="module" src="{{ asset('assets/js/visuals/percentage-change-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/percentage-change-visual.js')) ? filemtime(public_path('assets/js/visuals/percentage-change-visual.js')) : '39') }}"></script>
@endif
<!-- /RapidCalc PercentageChange V39 -->
<!-- RapidCalc Average V40 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'average')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-average.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-average.css')) ? filemtime(public_path('assets/css/rapidcalc-average.css')) : '40') }}">
<script type="module" src="{{ asset('assets/js/visuals/average-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/average-visual.js')) ? filemtime(public_path('assets/js/visuals/average-visual.js')) : '40') }}"></script>
@endif
<!-- /RapidCalc Average V40 -->
<!-- RapidCalc WeightedAverage V41 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'weighted-average')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-weighted-average.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-weighted-average.css')) ? filemtime(public_path('assets/css/rapidcalc-weighted-average.css')) : '41') }}">
<script type="module" src="{{ asset('assets/js/visuals/weighted-average-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/weighted-average-visual.js')) ? filemtime(public_path('assets/js/visuals/weighted-average-visual.js')) : '41') }}"></script>
@endif
<!-- /RapidCalc WeightedAverage V41 -->
<!-- RapidCalc Category Hubs V16.5 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-silos.css') }}?v=calculatorgrove-142">

<!-- RapidCalc StandardDeviation V43 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'standard-deviation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-standard-deviation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-standard-deviation.css')) ? filemtime(public_path('assets/css/rapidcalc-standard-deviation.css')) : '43') }}">
<script type="module" src="{{ asset('assets/js/visuals/standard-deviation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/standard-deviation-visual.js')) ? filemtime(public_path('assets/js/visuals/standard-deviation-visual.js')) : '43') }}"></script>
@endif
<!-- /RapidCalc StandardDeviation V43 -->
<!-- RapidCalc Fraction V44 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'fraction')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-fraction.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-fraction.css')) ? filemtime(public_path('assets/css/rapidcalc-fraction.css')) : '44') }}">
<script type="module" src="{{ asset('assets/js/visuals/fraction-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/fraction-visual.js')) ? filemtime(public_path('assets/js/visuals/fraction-visual.js')) : '44') }}"></script>
@endif
<!-- /RapidCalc Fraction V44 -->
<!-- RapidCalc GcfLcm V45 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'gcf-lcm')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-gcf-lcm.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-gcf-lcm.css')) ? filemtime(public_path('assets/css/rapidcalc-gcf-lcm.css')) : '45') }}">
<script type="module" src="{{ asset('assets/js/visuals/gcf-lcm-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/gcf-lcm-visual.js')) ? filemtime(public_path('assets/js/visuals/gcf-lcm-visual.js')) : '45') }}"></script>
@endif
<!-- /RapidCalc GcfLcm V45 -->
<!-- RapidCalc Quadratic V46 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'quadratic')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-quadratic.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-quadratic.css')) ? filemtime(public_path('assets/css/rapidcalc-quadratic.css')) : '46') }}">
<script type="module" src="{{ asset('assets/js/visuals/quadratic-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/quadratic-visual.js')) ? filemtime(public_path('assets/js/visuals/quadratic-visual.js')) : '46') }}"></script>
@endif
<!-- /RapidCalc Quadratic V46 -->
<!-- RapidCalc PrimeFactorization V47 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'prime-factorization')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-prime-factorization.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-prime-factorization.css')) ? filemtime(public_path('assets/css/rapidcalc-prime-factorization.css')) : '47') }}">
<script type="module" src="{{ asset('assets/js/visuals/prime-factorization-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/prime-factorization-visual.js')) ? filemtime(public_path('assets/js/visuals/prime-factorization-visual.js')) : '47') }}"></script>
@endif
<!-- /RapidCalc PrimeFactorization V47 -->
<!-- RapidCalc PermutationCombination V48 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'permutation-combination')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-permutation-combination.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-permutation-combination.css')) ? filemtime(public_path('assets/css/rapidcalc-permutation-combination.css')) : '48') }}">
<script type="module" src="{{ asset('assets/js/visuals/permutation-combination-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/permutation-combination-visual.js')) ? filemtime(public_path('assets/js/visuals/permutation-combination-visual.js')) : '48') }}"></script>
@endif
<!-- /RapidCalc PermutationCombination V48 -->
<!-- RapidCalc Logarithm V49 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'logarithm')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-logarithm.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-logarithm.css')) ? filemtime(public_path('assets/css/rapidcalc-logarithm.css')) : '49') }}">
<script type="module" src="{{ asset('assets/js/visuals/logarithm-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/logarithm-visual.js')) ? filemtime(public_path('assets/js/visuals/logarithm-visual.js')) : '49') }}"></script>
@endif
<!-- /RapidCalc Logarithm V49 -->
<!-- RapidCalc Exponent V50 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'exponent')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-exponent.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-exponent.css')) ? filemtime(public_path('assets/css/rapidcalc-exponent.css')) : '50') }}">
<script type="module" src="{{ asset('assets/js/visuals/exponent-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/exponent-visual.js')) ? filemtime(public_path('assets/js/visuals/exponent-visual.js')) : '50') }}"></script>
@endif
<!-- /RapidCalc Exponent V50 -->
<!-- RapidCalc Circle V51 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'circle')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-circle.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-circle.css')) ? filemtime(public_path('assets/css/rapidcalc-circle.css')) : '51') }}">
<script type="module" src="{{ asset('assets/js/visuals/circle-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/circle-visual.js')) ? filemtime(public_path('assets/js/visuals/circle-visual.js')) : '51') }}"></script>
@endif
<!-- /RapidCalc Circle V51 -->
<!-- RapidCalc Triangle V52 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'triangle')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-triangle.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-triangle.css')) ? filemtime(public_path('assets/css/rapidcalc-triangle.css')) : '52') }}">
<script type="module" src="{{ asset('assets/js/visuals/triangle-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/triangle-visual.js')) ? filemtime(public_path('assets/js/visuals/triangle-visual.js')) : '52') }}"></script>
@endif
<!-- /RapidCalc Triangle V52 -->
<!-- RapidCalc CylinderVolume V53 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cylinder-volume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cylinder-volume.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cylinder-volume.css')) ? filemtime(public_path('assets/css/rapidcalc-cylinder-volume.css')) : '53') }}">
<script type="module" src="{{ asset('assets/js/visuals/cylinder-volume-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cylinder-volume-visual.js')) ? filemtime(public_path('assets/js/visuals/cylinder-volume-visual.js')) : '53') }}"></script>
@endif
<!-- /RapidCalc CylinderVolume V53 -->
<!-- RapidCalc Sphere V54 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sphere')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sphere.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sphere.css')) ? filemtime(public_path('assets/css/rapidcalc-sphere.css')) : '54') }}">
<script type="module" src="{{ asset('assets/js/visuals/sphere-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sphere-visual.js')) ? filemtime(public_path('assets/js/visuals/sphere-visual.js')) : '54') }}"></script>
@endif
<!-- /RapidCalc Sphere V54 -->
<!-- RapidCalc DebtToIncome V55 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'debt-to-income')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-debt-to-income.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-debt-to-income.css')) ? filemtime(public_path('assets/css/rapidcalc-debt-to-income.css')) : '55') }}">
<script type="module" src="{{ asset('assets/js/visuals/debt-to-income-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/debt-to-income-visual.js')) ? filemtime(public_path('assets/js/visuals/debt-to-income-visual.js')) : '55') }}"></script>
@endif
<!-- /RapidCalc DebtToIncome V55 -->
<!-- RapidCalc Bmi V56 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bmi')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bmi.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bmi.css')) ? filemtime(public_path('assets/css/rapidcalc-bmi.css')) : '56') }}">
<script type="module" src="{{ asset('assets/js/visuals/bmi-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bmi-visual.js')) ? filemtime(public_path('assets/js/visuals/bmi-visual.js')) : '56') }}"></script>
@endif
<!-- /RapidCalc Bmi V56 -->
<!-- RapidCalc Concrete V57 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'concrete-volume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-concrete-volume.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-concrete-volume.css')) ? filemtime(public_path('assets/css/rapidcalc-concrete-volume.css')) : '57') }}">
<script type="module" src="{{ asset('assets/js/visuals/concrete-volume-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/concrete-volume-visual.js')) ? filemtime(public_path('assets/js/visuals/concrete-volume-visual.js')) : '57') }}"></script>
@endif
<!-- /RapidCalc Concrete V57 -->
<!-- RapidCalc LengthConverter V58 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'length-converter')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-length-converter.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-length-converter.css')) ? filemtime(public_path('assets/css/rapidcalc-length-converter.css')) : '58') }}">
<script type="module" src="{{ asset('assets/js/visuals/length-converter-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/length-converter-visual.js')) ? filemtime(public_path('assets/js/visuals/length-converter-visual.js')) : '58') }}"></script>
@endif
<!-- /RapidCalc LengthConverter V58 -->
<!-- RapidCalc Bmr V59 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bmr')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bmr.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bmr.css')) ? filemtime(public_path('assets/css/rapidcalc-bmr.css')) : '59') }}">
<script type="module" src="{{ asset('assets/js/visuals/bmr-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bmr-visual.js')) ? filemtime(public_path('assets/js/visuals/bmr-visual.js')) : '59') }}"></script>
@endif
<!-- /RapidCalc Bmr V59 -->
<!-- RapidCalc LoanComparison V60 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loan-comparison')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loan-comparison.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-loan-comparison.css')) ? filemtime(public_path('assets/css/rapidcalc-loan-comparison.css')) : '60') }}">
<script type="module" src="{{ asset('assets/js/visuals/loan-comparison-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/loan-comparison-visual.js')) ? filemtime(public_path('assets/js/visuals/loan-comparison-visual.js')) : '60') }}"></script>
@endif
<!-- /RapidCalc LoanComparison V60 -->
<!-- RapidCalc WeightConverter V61 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'weight-converter')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-weight-converter.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-weight-converter.css')) ? filemtime(public_path('assets/css/rapidcalc-weight-converter.css')) : '61') }}">
<script type="module" src="{{ asset('assets/js/visuals/weight-converter-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/weight-converter-visual.js')) ? filemtime(public_path('assets/js/visuals/weight-converter-visual.js')) : '61') }}"></script>
@endif
<!-- /RapidCalc WeightConverter V61 -->
<!-- RapidCalc Temperature V62 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'temperature')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-temperature.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-temperature.css')) ? filemtime(public_path('assets/css/rapidcalc-temperature.css')) : '62') }}">
<script type="module" src="{{ asset('assets/js/visuals/temperature-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/temperature-visual.js')) ? filemtime(public_path('assets/js/visuals/temperature-visual.js')) : '62') }}"></script>
@endif
<!-- /RapidCalc Temperature V62 -->
<!-- RapidCalc Density V64 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'density')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-density.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-density.css')) ? filemtime(public_path('assets/css/rapidcalc-density.css')) : '64') }}">
<script type="module" src="{{ asset('assets/js/visuals/density-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/density-visual.js')) ? filemtime(public_path('assets/js/visuals/density-visual.js')) : '64') }}"></script>
@endif
<!-- /RapidCalc Density V64 -->
<!-- RapidCalc Pace V64 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pace')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pace.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pace.css')) ? filemtime(public_path('assets/css/rapidcalc-pace.css')) : '64') }}">
<script type="module" src="{{ asset('assets/js/visuals/pace-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pace-visual.js')) ? filemtime(public_path('assets/js/visuals/pace-visual.js')) : '64') }}"></script>
@endif
<!-- /RapidCalc Pace V64 -->
<!-- RapidCalc Tile V65 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'tile')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-tile.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-tile.css')) ? filemtime(public_path('assets/css/rapidcalc-tile.css')) : '65') }}">
<script type="module" src="{{ asset('assets/js/visuals/tile-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/tile-visual.js')) ? filemtime(public_path('assets/js/visuals/tile-visual.js')) : '65') }}"></script>
@endif
<!-- /RapidCalc Tile V65 -->
<!-- RapidCalc Clean Spacing V169 -->
{{-- V177 scope: assets/css/rapidcalc-clean-spacing.css --}}
@if(($rcAssetCalculator177 || $rcAssetGuide177))
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-clean-spacing.css') }}?v=calculatorgrove-142">
@endif
<!-- RapidCalc VolumeConverter V66 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'volume-converter')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-volume-converter.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-volume-converter.css')) ? filemtime(public_path('assets/css/rapidcalc-volume-converter.css')) : '66') }}">
<script type="module" src="{{ asset('assets/js/visuals/volume-converter-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/volume-converter-visual.js')) ? filemtime(public_path('assets/js/visuals/volume-converter-visual.js')) : '66') }}"></script>
@endif
<!-- /RapidCalc VolumeConverter V66 -->
<!-- RapidCalc OhmsLaw V67 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'ohm')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-ohm.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-ohm.css')) ? filemtime(public_path('assets/css/rapidcalc-ohm.css')) : '67') }}">
<script type="module" src="{{ asset('assets/js/visuals/ohm-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/ohm-visual.js')) ? filemtime(public_path('assets/js/visuals/ohm-visual.js')) : '67') }}"></script>
@endif
<!-- /RapidCalc OhmsLaw V67 -->
<!-- RapidCalc SwimmingPace V68 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'swim')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-swim.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-swim.css')) ? filemtime(public_path('assets/css/rapidcalc-swim.css')) : '68') }}">
<script type="module" src="{{ asset('assets/js/visuals/swim-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/swim-visual.js')) ? filemtime(public_path('assets/js/visuals/swim-visual.js')) : '68') }}"></script>
@endif
<!-- /RapidCalc SwimmingPace V68 -->
<!-- RapidCalc ElectricityCost V69 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'electricity')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-electricity.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-electricity.css')) ? filemtime(public_path('assets/css/rapidcalc-electricity.css')) : '69') }}">
<script type="module" src="{{ asset('assets/js/visuals/electricity-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/electricity-visual.js')) ? filemtime(public_path('assets/js/visuals/electricity-visual.js')) : '69') }}"></script>
@endif
<!-- /RapidCalc ElectricityCost V69 -->
<!-- RapidCalc PercentageDifference V70 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'percentdiff')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-percentdiff.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-percentdiff.css')) ? filemtime(public_path('assets/css/rapidcalc-percentdiff.css')) : '70') }}">
<script type="module" src="{{ asset('assets/js/visuals/percentdiff-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/percentdiff-visual.js')) ? filemtime(public_path('assets/js/visuals/percentdiff-visual.js')) : '70') }}"></script>
@endif
<!-- /RapidCalc PercentageDifference V70 -->
<!-- RapidCalc Compact Home V170 -->
{{-- V177 scope: assets/css/rapidcalc-compact-directory.css --}}
@if($rcAssetHome177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compact-directory.css') }}?v=calculatorgrove-142">
@endif
<!-- RapidCalc Paint V71 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'paint')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-paint.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-paint.css')) ? filemtime(public_path('assets/css/rapidcalc-paint.css')) : '71') }}">
<script type="module" src="{{ asset('assets/js/visuals/paint-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/paint-visual.js')) ? filemtime(public_path('assets/js/visuals/paint-visual.js')) : '71') }}"></script>
@endif
<!-- /RapidCalc Paint V71 -->
<!-- RapidCalc BodySurfaceArea V72 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bsa')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bsa.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bsa.css')) ? filemtime(public_path('assets/css/rapidcalc-bsa.css')) : '72') }}">
<script type="module" src="{{ asset('assets/js/visuals/bsa-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bsa-visual.js')) ? filemtime(public_path('assets/js/visuals/bsa-visual.js')) : '72') }}"></script>
@endif
<!-- /RapidCalc BodySurfaceArea V72 -->
<!-- RapidCalc Mobile Topics V171 -->
{{-- V177 scope: assets/css/rapidcalc-mobile-topics.css --}}
@if($rcAssetHome177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mobile-topics.css') }}?v=calculatorgrove-142">
@endif
<!-- RapidCalc LoanAmount V73 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loanamount')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loanamount.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-loanamount.css')) ? filemtime(public_path('assets/css/rapidcalc-loanamount.css')) : '73') }}">
<script type="module" src="{{ asset('assets/js/visuals/loanamount-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/loanamount-visual.js')) ? filemtime(public_path('assets/js/visuals/loanamount-visual.js')) : '73') }}"></script>
@endif
<!-- /RapidCalc LoanAmount V73 -->
<!-- RapidCalc AreaConverter V74 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'areaconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-areaconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-areaconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-areaconvert.css')) : '74') }}">
<script type="module" src="{{ asset('assets/js/visuals/areaconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/areaconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/areaconvert-visual.js')) : '74') }}"></script>
@endif
<!-- /RapidCalc AreaConverter V74 -->
<!-- RapidCalc KineticEnergy V75 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'kinetic')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-kinetic.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-kinetic.css')) ? filemtime(public_path('assets/css/rapidcalc-kinetic.css')) : '75') }}">
<script type="module" src="{{ asset('assets/js/visuals/kinetic-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/kinetic-visual.js')) ? filemtime(public_path('assets/js/visuals/kinetic-visual.js')) : '75') }}"></script>
@endif
<!-- /RapidCalc KineticEnergy V75 -->
<!-- RapidCalc RunningSplits V76 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'splits')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-splits.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-splits.css')) ? filemtime(public_path('assets/css/rapidcalc-splits.css')) : '76') }}">
<script type="module" src="{{ asset('assets/js/visuals/splits-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/splits-visual.js')) ? filemtime(public_path('assets/js/visuals/splits-visual.js')) : '76') }}"></script>
@endif
<!-- /RapidCalc RunningSplits V76 -->
<!-- RapidCalc DateCalculator V77 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'datecalc')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-datecalc.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-datecalc.css')) ? filemtime(public_path('assets/css/rapidcalc-datecalc.css')) : '77') }}">
<script type="module" src="{{ asset('assets/js/visuals/datecalc-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/datecalc-visual.js')) ? filemtime(public_path('assets/js/visuals/datecalc-visual.js')) : '77') }}"></script>
@endif
<!-- /RapidCalc DateCalculator V77 -->
<!-- RapidCalc PercentError V78 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'percenterror')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-percenterror.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-percenterror.css')) ? filemtime(public_path('assets/css/rapidcalc-percenterror.css')) : '78') }}">
<script type="module" src="{{ asset('assets/js/visuals/percenterror-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/percenterror-visual.js')) ? filemtime(public_path('assets/js/visuals/percenterror-visual.js')) : '78') }}"></script>
@endif
<!-- /RapidCalc PercentError V78 -->
<!-- RapidCalc Gravel V79 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'gravel')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-gravel.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-gravel.css')) ? filemtime(public_path('assets/css/rapidcalc-gravel.css')) : '79') }}">
<script type="module" src="{{ asset('assets/js/visuals/gravel-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/gravel-visual.js')) ? filemtime(public_path('assets/js/visuals/gravel-visual.js')) : '79') }}"></script>
@endif
<!-- /RapidCalc Gravel V79 -->
<!-- RapidCalc Quick Finder V173 -->
{{-- V177 scope: assets/css/rapidcalc-quick-finder.css --}}
@if($rcAssetHome177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-quick-finder.css') }}?v=calculatorgrove-142">
@endif
<!-- RapidCalc SpeedConverter V80 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'speedconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-speedconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-speedconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-speedconvert.css')) : '80') }}">
<script type="module" src="{{ asset('assets/js/visuals/speedconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/speedconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/speedconvert-visual.js')) : '80') }}"></script>
@endif
<!-- /RapidCalc SpeedConverter V80 -->
<!-- RapidCalc Force V81 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'force')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-force.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-force.css')) ? filemtime(public_path('assets/css/rapidcalc-force.css')) : '81') }}">
<script type="module" src="{{ asset('assets/js/visuals/force-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/force-visual.js')) ? filemtime(public_path('assets/js/visuals/force-visual.js')) : '81') }}"></script>
@endif
<!-- /RapidCalc Force V81 -->
<!-- RapidCalc Vat V82 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'vat')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-vat.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-vat.css')) ? filemtime(public_path('assets/css/rapidcalc-vat.css')) : '82') }}">
<script type="module" src="{{ asset('assets/js/visuals/vat-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/vat-visual.js')) ? filemtime(public_path('assets/js/visuals/vat-visual.js')) : '82') }}"></script>
@endif
<!-- /RapidCalc Vat V82 -->
<!-- RapidCalc ArithmeticSequence V83 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'arithmetic')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-arithmetic.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-arithmetic.css')) ? filemtime(public_path('assets/css/rapidcalc-arithmetic.css')) : '83') }}">
<script type="module" src="{{ asset('assets/js/visuals/arithmetic-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/arithmetic-visual.js')) ? filemtime(public_path('assets/js/visuals/arithmetic-visual.js')) : '83') }}"></script>
@endif
<!-- /RapidCalc ArithmeticSequence V83 -->
<!-- RapidCalc DownloadTime V84 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'downloadtime')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-downloadtime.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-downloadtime.css')) ? filemtime(public_path('assets/css/rapidcalc-downloadtime.css')) : '84') }}">
<script type="module" src="{{ asset('assets/js/visuals/downloadtime-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/downloadtime-visual.js')) ? filemtime(public_path('assets/js/visuals/downloadtime-visual.js')) : '84') }}"></script>
@endif
<!-- /RapidCalc DownloadTime V84 -->
<!-- RapidCalc RoofPitch V86 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'roofpitch')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-roofpitch.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-roofpitch.css')) ? filemtime(public_path('assets/css/rapidcalc-roofpitch.css')) : '86') }}">
<script type="module" src="{{ asset('assets/js/visuals/roofpitch-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/roofpitch-visual.js')) ? filemtime(public_path('assets/js/visuals/roofpitch-visual.js')) : '86') }}"></script>
@endif
<!-- /RapidCalc RoofPitch V86 -->
<!-- RapidCalc PayRaise V88 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'payraise')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-payraise.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-payraise.css')) ? filemtime(public_path('assets/css/rapidcalc-payraise.css')) : '88') }}">
<script type="module" src="{{ asset('assets/js/visuals/payraise-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/payraise-visual.js')) ? filemtime(public_path('assets/js/visuals/payraise-visual.js')) : '88') }}"></script>
@endif
<!-- /RapidCalc PayRaise V88 -->
<!-- RapidCalc WaistHeight V89 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'waistheight')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-waistheight.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-waistheight.css')) ? filemtime(public_path('assets/css/rapidcalc-waistheight.css')) : '89') }}">
<script type="module" src="{{ asset('assets/js/visuals/waistheight-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/waistheight-visual.js')) ? filemtime(public_path('assets/js/visuals/waistheight-visual.js')) : '89') }}"></script>
@endif
<!-- /RapidCalc WaistHeight V89 -->
<!-- RapidCalc DoublingTime V90 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'doubler')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-doubler.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-doubler.css')) ? filemtime(public_path('assets/css/rapidcalc-doubler.css')) : '90') }}">
<script type="module" src="{{ asset('assets/js/visuals/doubler-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/doubler-visual.js')) ? filemtime(public_path('assets/js/visuals/doubler-visual.js')) : '90') }}"></script>
@endif
<!-- /RapidCalc DoublingTime V90 -->
<!-- RapidCalc Drywall V90 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'drywall')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-drywall.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-drywall.css')) ? filemtime(public_path('assets/css/rapidcalc-drywall.css')) : '90') }}">
<script type="module" src="{{ asset('assets/js/visuals/drywall-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/drywall-visual.js')) ? filemtime(public_path('assets/js/visuals/drywall-visual.js')) : '90') }}"></script>
@endif
<!-- /RapidCalc Drywall V90 -->
<!-- RapidCalc FuelEconomy V90 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'fueleconomy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-fueleconomy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-fueleconomy.css')) ? filemtime(public_path('assets/css/rapidcalc-fueleconomy.css')) : '90') }}">
<script type="module" src="{{ asset('assets/js/visuals/fueleconomy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/fueleconomy-visual.js')) ? filemtime(public_path('assets/js/visuals/fueleconomy-visual.js')) : '90') }}"></script>
@endif
<!-- /RapidCalc FuelEconomy V90 -->
<!-- RapidCalc Power V90 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'power')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-power.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-power.css')) ? filemtime(public_path('assets/css/rapidcalc-power.css')) : '90') }}">
<script type="module" src="{{ asset('assets/js/visuals/power-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/power-visual.js')) ? filemtime(public_path('assets/js/visuals/power-visual.js')) : '90') }}"></script>
@endif
<!-- /RapidCalc Power V90 -->
<!-- RapidCalc RunningCadence V90 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cadence')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cadence.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cadence.css')) ? filemtime(public_path('assets/css/rapidcalc-cadence.css')) : '90') }}">
<script type="module" src="{{ asset('assets/js/visuals/cadence-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cadence-visual.js')) ? filemtime(public_path('assets/js/visuals/cadence-visual.js')) : '90') }}"></script>
@endif
<!-- /RapidCalc RunningCadence V90 -->
<!-- RapidCalc BondCurrentYield V93 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'currentyield')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-currentyield.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-currentyield.css')) ? filemtime(public_path('assets/css/rapidcalc-currentyield.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/currentyield-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/currentyield-visual.js')) ? filemtime(public_path('assets/js/visuals/currentyield-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc BondCurrentYield V93 -->
<!-- RapidCalc LapTime V93 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'laptime')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-laptime.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-laptime.css')) ? filemtime(public_path('assets/css/rapidcalc-laptime.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/laptime-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/laptime-visual.js')) ? filemtime(public_path('assets/js/visuals/laptime-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc LapTime V93 -->
<!-- RapidCalc ZScore V93 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'zscore')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-zscore.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-zscore.css')) ? filemtime(public_path('assets/css/rapidcalc-zscore.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/zscore-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/zscore-visual.js')) ? filemtime(public_path('assets/js/visuals/zscore-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc ZScore V93 -->
<!-- RapidCalc Brick V93 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'brick')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-brick.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-brick.css')) ? filemtime(public_path('assets/css/rapidcalc-brick.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/brick-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/brick-visual.js')) ? filemtime(public_path('assets/js/visuals/brick-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc Brick V93 -->
<!-- RapidCalc AngleConverter V93 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'angleconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-angleconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-angleconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-angleconvert.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/angleconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/angleconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/angleconvert-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc AngleConverter V93 -->
<!-- RapidCalc OperatingMargin V94 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'operatingmargin')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-operatingmargin.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-operatingmargin.css')) ? filemtime(public_path('assets/css/rapidcalc-operatingmargin.css')) : '94') }}">
<script type="module" src="{{ asset('assets/js/visuals/operatingmargin-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/operatingmargin-visual.js')) ? filemtime(public_path('assets/js/visuals/operatingmargin-visual.js')) : '94') }}"></script>
@endif
<!-- /RapidCalc OperatingMargin V94 -->
<!-- RapidCalc StepLength V94 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'steplength')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-steplength.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-steplength.css')) ? filemtime(public_path('assets/css/rapidcalc-steplength.css')) : '94') }}">
<script type="module" src="{{ asset('assets/js/visuals/steplength-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/steplength-visual.js')) ? filemtime(public_path('assets/js/visuals/steplength-visual.js')) : '94') }}"></script>
@endif
<!-- /RapidCalc StepLength V94 -->
<!-- RapidCalc Midpoint V94 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'midpoint')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-midpoint.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-midpoint.css')) ? filemtime(public_path('assets/css/rapidcalc-midpoint.css')) : '94') }}">
<script type="module" src="{{ asset('assets/js/visuals/midpoint-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/midpoint-visual.js')) ? filemtime(public_path('assets/js/visuals/midpoint-visual.js')) : '94') }}"></script>
@endif
<!-- /RapidCalc Midpoint V94 -->
<!-- RapidCalc Momentum V94 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'momentum')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-momentum.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-momentum.css')) ? filemtime(public_path('assets/css/rapidcalc-momentum.css')) : '94') }}">
<script type="module" src="{{ asset('assets/js/visuals/momentum-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/momentum-visual.js')) ? filemtime(public_path('assets/js/visuals/momentum-visual.js')) : '94') }}"></script>
@endif
<!-- /RapidCalc Momentum V94 -->
<!-- RapidCalc TimeConverter V94 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'timeconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-timeconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-timeconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-timeconvert.css')) : '94') }}">
<script type="module" src="{{ asset('assets/js/visuals/timeconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/timeconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/timeconvert-visual.js')) : '94') }}"></script>
@endif
<!-- /RapidCalc TimeConverter V94 -->
<!-- RapidCalc BusinessDays V92 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'businessdays')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-businessdays.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-businessdays.css')) ? filemtime(public_path('assets/css/rapidcalc-businessdays.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/businessdays-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/businessdays-visual.js')) ? filemtime(public_path('assets/js/visuals/businessdays-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc BusinessDays V92 -->
<!-- RapidCalc EnergyConverter V92 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'energyconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-energyconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-energyconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-energyconvert.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/energyconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/energyconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/energyconvert-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc EnergyConverter V92 -->
<!-- RapidCalc Asphalt V92 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'asphalt')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-asphalt.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-asphalt.css')) ? filemtime(public_path('assets/css/rapidcalc-asphalt.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/asphalt-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/asphalt-visual.js')) ? filemtime(public_path('assets/js/visuals/asphalt-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc Asphalt V92 -->
<!-- RapidCalc Wavelength V92 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'wavelength')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-wavelength.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-wavelength.css')) ? filemtime(public_path('assets/css/rapidcalc-wavelength.css')) : '92') }}">
<script type="module" src="{{ asset('assets/js/visuals/wavelength-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/wavelength-visual.js')) ? filemtime(public_path('assets/js/visuals/wavelength-visual.js')) : '92') }}"></script>
@endif
<!-- /RapidCalc Wavelength V92 -->
<!-- RapidCalc Fence V95 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'fence')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-fence.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-fence.css')) ? filemtime(public_path('assets/css/rapidcalc-fence.css')) : '95') }}">
<script type="module" src="{{ asset('assets/js/visuals/fence-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/fence-visual.js')) ? filemtime(public_path('assets/js/visuals/fence-visual.js')) : '95') }}"></script>
@endif
<!-- /RapidCalc Fence V95 -->
<!-- RapidCalc PotentialEnergy V95 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'potentialenergy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-potentialenergy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-potentialenergy.css')) ? filemtime(public_path('assets/css/rapidcalc-potentialenergy.css')) : '95') }}">
<script type="module" src="{{ asset('assets/js/visuals/potentialenergy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/potentialenergy-visual.js')) ? filemtime(public_path('assets/js/visuals/potentialenergy-visual.js')) : '95') }}"></script>
@endif
<!-- /RapidCalc PotentialEnergy V95 -->
<!-- RapidCalc ScreenSize V95 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'screensize')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-screensize.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-screensize.css')) ? filemtime(public_path('assets/css/rapidcalc-screensize.css')) : '95') }}">
<script type="module" src="{{ asset('assets/js/visuals/screensize-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/screensize-visual.js')) ? filemtime(public_path('assets/js/visuals/screensize-visual.js')) : '95') }}"></script>
@endif
<!-- /RapidCalc ScreenSize V95 -->
<!-- RapidCalc RectangularPrism V95 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rectprism')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rectprism.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rectprism.css')) ? filemtime(public_path('assets/css/rapidcalc-rectprism.css')) : '95') }}">
<script type="module" src="{{ asset('assets/js/visuals/rectprism-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rectprism-visual.js')) ? filemtime(public_path('assets/js/visuals/rectprism-visual.js')) : '95') }}"></script>
@endif
<!-- /RapidCalc RectangularPrism V95 -->
<!-- RapidCalc BikeGear V95 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bikegear')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bikegear.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bikegear.css')) ? filemtime(public_path('assets/css/rapidcalc-bikegear.css')) : '95') }}">
<script type="module" src="{{ asset('assets/js/visuals/bikegear-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bikegear-visual.js')) ? filemtime(public_path('assets/js/visuals/bikegear-visual.js')) : '95') }}"></script>
@endif
<!-- /RapidCalc BikeGear V95 -->
<!-- RapidCalc ScientificNotation V91 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'scientificnotation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-scientificnotation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-scientificnotation.css')) ? filemtime(public_path('assets/css/rapidcalc-scientificnotation.css')) : '91') }}">
<script type="module" src="{{ asset('assets/js/visuals/scientificnotation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/scientificnotation-visual.js')) ? filemtime(public_path('assets/js/visuals/scientificnotation-visual.js')) : '91') }}"></script>
@endif
<!-- /RapidCalc ScientificNotation V91 -->
<!-- RapidCalc WorkHours V91 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'workhours')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-workhours.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-workhours.css')) ? filemtime(public_path('assets/css/rapidcalc-workhours.css')) : '91') }}">
<script type="module" src="{{ asset('assets/js/visuals/workhours-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/workhours-visual.js')) ? filemtime(public_path('assets/js/visuals/workhours-visual.js')) : '91') }}"></script>
@endif
<!-- /RapidCalc WorkHours V91 -->
<!-- RapidCalc DataStorage V91 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'datastorage')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-datastorage.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-datastorage.css')) ? filemtime(public_path('assets/css/rapidcalc-datastorage.css')) : '91') }}">
<script type="module" src="{{ asset('assets/js/visuals/datastorage-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/datastorage-visual.js')) ? filemtime(public_path('assets/js/visuals/datastorage-visual.js')) : '91') }}"></script>
@endif
<!-- /RapidCalc DataStorage V91 -->
<!-- RapidCalc Mulch V91 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'mulch')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mulch.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-mulch.css')) ? filemtime(public_path('assets/css/rapidcalc-mulch.css')) : '91') }}">
<script type="module" src="{{ asset('assets/js/visuals/mulch-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/mulch-visual.js')) ? filemtime(public_path('assets/js/visuals/mulch-visual.js')) : '91') }}"></script>
@endif
<!-- /RapidCalc Mulch V91 -->
<!-- RapidCalc Acceleration V91 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'acceleration')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-acceleration.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-acceleration.css')) ? filemtime(public_path('assets/css/rapidcalc-acceleration.css')) : '91') }}">
<script type="module" src="{{ asset('assets/js/visuals/acceleration-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/acceleration-visual.js')) ? filemtime(public_path('assets/js/visuals/acceleration-visual.js')) : '91') }}"></script>
@endif
<!-- /RapidCalc Acceleration V91 -->
<!-- RapidCalc Support V174 -->
{{-- V177 scope: assets/css/rapidcalc-support.css --}}
@if($rcAssetSupport177)
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-support.css') }}?v=calculatorgrove-142">
@endif
<!-- RapidCalc CurrentRatio V97 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'currentratio')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-currentratio.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-currentratio.css')) ? filemtime(public_path('assets/css/rapidcalc-currentratio.css')) : '97') }}">
<script type="module" src="{{ asset('assets/js/visuals/currentratio-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/currentratio-visual.js')) ? filemtime(public_path('assets/js/visuals/currentratio-visual.js')) : '97') }}"></script>
@endif
<!-- /RapidCalc CurrentRatio V97 -->
<!-- RapidCalc Pressure V97 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pressure')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pressure.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pressure.css')) ? filemtime(public_path('assets/css/rapidcalc-pressure.css')) : '97') }}">
<script type="module" src="{{ asset('assets/js/visuals/pressure-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pressure-visual.js')) ? filemtime(public_path('assets/js/visuals/pressure-visual.js')) : '97') }}"></script>
@endif
<!-- /RapidCalc Pressure V97 -->
<!-- RapidCalc Cone V97 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cone')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cone.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cone.css')) ? filemtime(public_path('assets/css/rapidcalc-cone.css')) : '97') }}">
<script type="module" src="{{ asset('assets/js/visuals/cone-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cone-visual.js')) ? filemtime(public_path('assets/js/visuals/cone-visual.js')) : '97') }}"></script>
@endif
<!-- /RapidCalc Cone V97 -->
<!-- RapidCalc ReadingTime V97 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'readingtime')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-readingtime.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-readingtime.css')) ? filemtime(public_path('assets/css/rapidcalc-readingtime.css')) : '97') }}">
<script type="module" src="{{ asset('assets/js/visuals/readingtime-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/readingtime-visual.js')) ? filemtime(public_path('assets/js/visuals/readingtime-visual.js')) : '97') }}"></script>
@endif
<!-- /RapidCalc ReadingTime V97 -->
<!-- RapidCalc Flooring V97 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'flooring')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-flooring.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-flooring.css')) ? filemtime(public_path('assets/css/rapidcalc-flooring.css')) : '97') }}">
<script type="module" src="{{ asset('assets/js/visuals/flooring-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/flooring-visual.js')) ? filemtime(public_path('assets/js/visuals/flooring-visual.js')) : '97') }}"></script>
@endif
<!-- /RapidCalc Flooring V97 -->
<!-- RapidCalc Dscr V98 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'dscr')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-dscr.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-dscr.css')) ? filemtime(public_path('assets/css/rapidcalc-dscr.css')) : '98') }}">
<script type="module" src="{{ asset('assets/js/visuals/dscr-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/dscr-visual.js')) ? filemtime(public_path('assets/js/visuals/dscr-visual.js')) : '98') }}"></script>
@endif
<!-- /RapidCalc Dscr V98 -->
<!-- RapidCalc MechanicalWork V98 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'work')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-work.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-work.css')) ? filemtime(public_path('assets/css/rapidcalc-work.css')) : '98') }}">
<script type="module" src="{{ asset('assets/js/visuals/work-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/work-visual.js')) ? filemtime(public_path('assets/js/visuals/work-visual.js')) : '98') }}"></script>
@endif
<!-- /RapidCalc MechanicalWork V98 -->
<!-- RapidCalc Trapezoid V98 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'trapezoid')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-trapezoid.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-trapezoid.css')) ? filemtime(public_path('assets/css/rapidcalc-trapezoid.css')) : '98') }}">
<script type="module" src="{{ asset('assets/js/visuals/trapezoid-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/trapezoid-visual.js')) ? filemtime(public_path('assets/js/visuals/trapezoid-visual.js')) : '98') }}"></script>
@endif
<!-- /RapidCalc Trapezoid V98 -->
<!-- RapidCalc BaseballAverage V98 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'battingaverage')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-battingaverage.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-battingaverage.css')) ? filemtime(public_path('assets/css/rapidcalc-battingaverage.css')) : '98') }}">
<script type="module" src="{{ asset('assets/js/visuals/battingaverage-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/battingaverage-visual.js')) ? filemtime(public_path('assets/js/visuals/battingaverage-visual.js')) : '98') }}"></script>
@endif
<!-- /RapidCalc BaseballAverage V98 -->
<!-- RapidCalc ForceConverter V98 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'forceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-forceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-forceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-forceconvert.css')) : '98') }}">
<script type="module" src="{{ asset('assets/js/visuals/forceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/forceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/forceconvert-visual.js')) : '98') }}"></script>
@endif
<!-- /RapidCalc ForceConverter V98 -->
<!-- RapidCalc Currency Style V176 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-currency-style.css') }}?v=calculatorgrove-142">
<!-- RapidCalc WaistHip V99 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'waisthip')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-waisthip.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-waisthip.css')) ? filemtime(public_path('assets/css/rapidcalc-waisthip.css')) : '99') }}">
<script type="module" src="{{ asset('assets/js/visuals/waisthip-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/waisthip-visual.js')) ? filemtime(public_path('assets/js/visuals/waisthip-visual.js')) : '99') }}"></script>
@endif
<!-- /RapidCalc WaistHip V99 -->
<!-- RapidCalc BoardFoot V99 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'boardfoot')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-boardfoot.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-boardfoot.css')) ? filemtime(public_path('assets/css/rapidcalc-boardfoot.css')) : '99') }}">
<script type="module" src="{{ asset('assets/js/visuals/boardfoot-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/boardfoot-visual.js')) ? filemtime(public_path('assets/js/visuals/boardfoot-visual.js')) : '99') }}"></script>
@endif
<!-- /RapidCalc BoardFoot V99 -->
<!-- RapidCalc Torque V99 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'torque')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-torque.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-torque.css')) ? filemtime(public_path('assets/css/rapidcalc-torque.css')) : '99') }}">
<script type="module" src="{{ asset('assets/js/visuals/torque-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/torque-visual.js')) ? filemtime(public_path('assets/js/visuals/torque-visual.js')) : '99') }}"></script>
@endif
<!-- /RapidCalc Torque V99 -->
<!-- RapidCalc EllipseArea V99 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'ellipsearea')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-ellipsearea.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-ellipsearea.css')) ? filemtime(public_path('assets/css/rapidcalc-ellipsearea.css')) : '99') }}">
<script type="module" src="{{ asset('assets/js/visuals/ellipsearea-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/ellipsearea-visual.js')) ? filemtime(public_path('assets/js/visuals/ellipsearea-visual.js')) : '99') }}"></script>
@endif
<!-- /RapidCalc EllipseArea V99 -->
<!-- RapidCalc CashOnCash V99 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cashoncash')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cashoncash.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cashoncash.css')) ? filemtime(public_path('assets/css/rapidcalc-cashoncash.css')) : '99') }}">
<script type="module" src="{{ asset('assets/js/visuals/cashoncash-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cashoncash-visual.js')) ? filemtime(public_path('assets/js/visuals/cashoncash-visual.js')) : '99') }}"></script>
@endif
<!-- /RapidCalc CashOnCash V99 -->

@include('components.rapidcalc-seo-v177')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-accessible-content-v177.css') }}?v=calculatorgrove-142">
<!-- RapidCalc Legacy Details V102 -->
@if(isset($calculator) && in_array(($calculator['engine'] ?? null), ['speed-distance-time', 'date-difference', 'area', 'volume', 'perimeter', 'pythagorean', 'compound', 'loan', 'mortgage', 'sip-growth', 'retirement-growth', 'auto-loan', 'loan-payoff', 'savings-goal', 'time', 'grade', 'credit-card-payoff', 'rent-vs-buy', 'age', 'cagr', 'roi', 'break-even', 'profit-margin', 'sales-tax', 'simple-interest', 'inflation', 'apy', 'payback-period', 'npv', 'irr', 'salary', 'percentage'], true))
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-legacy-details.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-legacy-details.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/legacy-details.js') }}?v={{ filemtime(public_path('assets/js/visuals/legacy-details.js')) }}"></script>
@endif
<!-- /RapidCalc Legacy Details V102 -->
<!-- RapidCalc DividendYield V105 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'dividendyield')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-dividendyield.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-dividendyield.css')) ? filemtime(public_path('assets/css/rapidcalc-dividendyield.css')) : '105') }}">
<script type="module" src="{{ asset('assets/js/visuals/dividendyield-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/dividendyield-visual.js')) ? filemtime(public_path('assets/js/visuals/dividendyield-visual.js')) : '105') }}"></script>
@endif
<!-- /RapidCalc DividendYield V105 -->
<!-- RapidCalc Wallpaper V105 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'wallpaper')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-wallpaper.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-wallpaper.css')) ? filemtime(public_path('assets/css/rapidcalc-wallpaper.css')) : '105') }}">
<script type="module" src="{{ asset('assets/js/visuals/wallpaper-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/wallpaper-visual.js')) ? filemtime(public_path('assets/js/visuals/wallpaper-visual.js')) : '105') }}"></script>
@endif
<!-- /RapidCalc Wallpaper V105 -->
<!-- RapidCalc FrequencyConverter V105 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'frequencyconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-frequencyconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-frequencyconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-frequencyconvert.css')) : '105') }}">
<script type="module" src="{{ asset('assets/js/visuals/frequencyconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/frequencyconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/frequencyconvert-visual.js')) : '105') }}"></script>
@endif
<!-- /RapidCalc FrequencyConverter V105 -->
<!-- RapidCalc HookesLaw V105 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'hookeslaw')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-hookeslaw.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-hookeslaw.css')) ? filemtime(public_path('assets/css/rapidcalc-hookeslaw.css')) : '105') }}">
<script type="module" src="{{ asset('assets/js/visuals/hookeslaw-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/hookeslaw-visual.js')) ? filemtime(public_path('assets/js/visuals/hookeslaw-visual.js')) : '105') }}"></script>
@endif
<!-- /RapidCalc HookesLaw V105 -->
<!-- RapidCalc RacePredictor V105 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'racepredict')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-racepredict.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-racepredict.css')) ? filemtime(public_path('assets/css/rapidcalc-racepredict.css')) : '105') }}">
<script type="module" src="{{ asset('assets/js/visuals/racepredict-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/racepredict-visual.js')) ? filemtime(public_path('assets/js/visuals/racepredict-visual.js')) : '105') }}"></script>
@endif
<!-- /RapidCalc RacePredictor V105 -->
<!-- RapidCalc PresentValue V106 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'presentvalue')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-presentvalue.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-presentvalue.css')) ? filemtime(public_path('assets/css/rapidcalc-presentvalue.css')) : '106') }}">
<script type="module" src="{{ asset('assets/js/visuals/presentvalue-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/presentvalue-visual.js')) ? filemtime(public_path('assets/js/visuals/presentvalue-visual.js')) : '106') }}"></script>
@endif
<!-- /RapidCalc PresentValue V106 -->
<!-- RapidCalc Rebar V106 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rebar')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rebar.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rebar.css')) ? filemtime(public_path('assets/css/rapidcalc-rebar.css')) : '106') }}">
<script type="module" src="{{ asset('assets/js/visuals/rebar-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rebar-visual.js')) ? filemtime(public_path('assets/js/visuals/rebar-visual.js')) : '106') }}"></script>
@endif
<!-- /RapidCalc Rebar V106 -->
<!-- RapidCalc FlowRate V106 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'flowrateconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-flowrateconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-flowrateconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-flowrateconvert.css')) : '106') }}">
<script type="module" src="{{ asset('assets/js/visuals/flowrateconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/flowrateconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/flowrateconvert-visual.js')) : '106') }}"></script>
@endif
<!-- /RapidCalc FlowRate V106 -->
<!-- RapidCalc SpecificHeat V106 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'specificheat')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-specificheat.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-specificheat.css')) ? filemtime(public_path('assets/css/rapidcalc-specificheat.css')) : '106') }}">
<script type="module" src="{{ asset('assets/js/visuals/specificheat-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/specificheat-visual.js')) ? filemtime(public_path('assets/js/visuals/specificheat-visual.js')) : '106') }}"></script>
@endif
<!-- /RapidCalc SpecificHeat V106 -->
<!-- RapidCalc SphericalCap V106 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sphericalcap')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sphericalcap.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sphericalcap.css')) ? filemtime(public_path('assets/css/rapidcalc-sphericalcap.css')) : '106') }}">
<script type="module" src="{{ asset('assets/js/visuals/sphericalcap-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sphericalcap-visual.js')) ? filemtime(public_path('assets/js/visuals/sphericalcap-visual.js')) : '106') }}"></script>
@endif
<!-- /RapidCalc SphericalCap V106 -->
{{-- RapidCalc demo-only stylesheet V189 --}}
@if(\App\Support\RapidCalcDemoAds190::enabled())
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-demo-ads189.css') }}?v=calculatorgrove-142">
@endif
@php echo \App\Support\RapidCalcPageCss183::render(ob_get_clean()); @endphp
<!-- RapidCalc EmergencyFund V107 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'emergencyfund')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-emergencyfund.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-emergencyfund.css')) ? filemtime(public_path('assets/css/rapidcalc-emergencyfund.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/emergencyfund-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/emergencyfund-visual.js')) ? filemtime(public_path('assets/js/visuals/emergencyfund-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc EmergencyFund V107 -->
<!-- RapidCalc Topsoil V107 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'topsoil')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-topsoil.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-topsoil.css')) ? filemtime(public_path('assets/css/rapidcalc-topsoil.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/topsoil-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/topsoil-visual.js')) ? filemtime(public_path('assets/js/visuals/topsoil-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc Topsoil V107 -->
<!-- RapidCalc DataRate V107 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'datarate')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-datarate.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-datarate.css')) ? filemtime(public_path('assets/css/rapidcalc-datarate.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/datarate-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/datarate-visual.js')) ? filemtime(public_path('assets/js/visuals/datarate-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc DataRate V107 -->
<!-- RapidCalc Centripetal V107 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'centripetal')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-centripetal.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-centripetal.css')) ? filemtime(public_path('assets/css/rapidcalc-centripetal.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/centripetal-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/centripetal-visual.js')) ? filemtime(public_path('assets/js/visuals/centripetal-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc Centripetal V107 -->
<!-- RapidCalc ComplexNumber V107 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'complexnumber')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-complexnumber.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-complexnumber.css')) ? filemtime(public_path('assets/css/rapidcalc-complexnumber.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/complexnumber-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/complexnumber-visual.js')) ? filemtime(public_path('assets/js/visuals/complexnumber-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc ComplexNumber V107 -->
<!-- RapidCalc NetWorth V108 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'networth')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-networth.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-networth.css')) ? filemtime(public_path('assets/css/rapidcalc-networth.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/networth-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/networth-visual.js')) ? filemtime(public_path('assets/js/visuals/networth-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc NetWorth V108 -->
<!-- RapidCalc Grout V108 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'grout')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-grout.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-grout.css')) ? filemtime(public_path('assets/css/rapidcalc-grout.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/grout-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/grout-visual.js')) ? filemtime(public_path('assets/js/visuals/grout-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc Grout V108 -->
<!-- RapidCalc TorqueConverter V108 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'torqueconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-torqueconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-torqueconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-torqueconvert.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/torqueconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/torqueconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/torqueconvert-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc TorqueConverter V108 -->
<!-- RapidCalc IdealGas V108 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'idealgas')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-idealgas.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-idealgas.css')) ? filemtime(public_path('assets/css/rapidcalc-idealgas.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/idealgas-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/idealgas-visual.js')) ? filemtime(public_path('assets/js/visuals/idealgas-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc IdealGas V108 -->
<!-- RapidCalc StandardError V108 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'standarderror')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-standarderror.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-standarderror.css')) ? filemtime(public_path('assets/css/rapidcalc-standarderror.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/standarderror-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/standarderror-visual.js')) ? filemtime(public_path('assets/js/visuals/standarderror-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc StandardError V108 -->
<!-- RapidCalc BondPrice V109 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bondprice')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bondprice.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bondprice.css')) ? filemtime(public_path('assets/css/rapidcalc-bondprice.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/bondprice-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bondprice-visual.js')) ? filemtime(public_path('assets/js/visuals/bondprice-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc BondPrice V109 -->
<!-- RapidCalc MeetingCost V109 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'meetingcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-meetingcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-meetingcost.css')) ? filemtime(public_path('assets/css/rapidcalc-meetingcost.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/meetingcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/meetingcost-visual.js')) ? filemtime(public_path('assets/js/visuals/meetingcost-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc MeetingCost V109 -->
<!-- RapidCalc Buoyancy V109 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'buoyancy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-buoyancy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-buoyancy.css')) ? filemtime(public_path('assets/css/rapidcalc-buoyancy.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/buoyancy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/buoyancy-visual.js')) ? filemtime(public_path('assets/js/visuals/buoyancy-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc Buoyancy V109 -->
<!-- RapidCalc DistanceFormula V109 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'distanceformula')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-distanceformula.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-distanceformula.css')) ? filemtime(public_path('assets/css/rapidcalc-distanceformula.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/distanceformula-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/distanceformula-visual.js')) ? filemtime(public_path('assets/js/visuals/distanceformula-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc DistanceFormula V109 -->
<!-- RapidCalc TrainingVolume V109 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'trainingvolume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-trainingvolume.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-trainingvolume.css')) ? filemtime(public_path('assets/css/rapidcalc-trainingvolume.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/trainingvolume-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/trainingvolume-visual.js')) ? filemtime(public_path('assets/js/visuals/trainingvolume-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc TrainingVolume V109 -->
<!-- RapidCalc AnnuityPayout V110 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'annuitypayout')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-annuitypayout.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-annuitypayout.css')) ? filemtime(public_path('assets/css/rapidcalc-annuitypayout.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/annuitypayout-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/annuitypayout-visual.js')) ? filemtime(public_path('assets/js/visuals/annuitypayout-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc AnnuityPayout V110 -->
<!-- RapidCalc Excavation V110 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'excavation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-excavation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-excavation.css')) ? filemtime(public_path('assets/css/rapidcalc-excavation.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/excavation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/excavation-visual.js')) ? filemtime(public_path('assets/js/visuals/excavation-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc Excavation V110 -->
<!-- RapidCalc AccelerationConverter V110 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'accelerationconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-accelerationconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-accelerationconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-accelerationconvert.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/accelerationconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/accelerationconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/accelerationconvert-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc AccelerationConverter V110 -->
<!-- RapidCalc FrictionForce V110 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'frictionforce')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-frictionforce.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-frictionforce.css')) ? filemtime(public_path('assets/css/rapidcalc-frictionforce.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/frictionforce-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/frictionforce-visual.js')) ? filemtime(public_path('assets/js/visuals/frictionforce-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc FrictionForce V110 -->
<!-- RapidCalc BillSplit V110 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'billsplit')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-billsplit.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-billsplit.css')) ? filemtime(public_path('assets/css/rapidcalc-billsplit.css')) : '107') }}">
<script type="module" src="{{ asset('assets/js/visuals/billsplit-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/billsplit-visual.js')) ? filemtime(public_path('assets/js/visuals/billsplit-visual.js')) : '107') }}"></script>
@endif
<!-- /RapidCalc BillSplit V110 -->
<!-- RapidCalc CircleSector V111 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'circlesector')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-circlesector.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-circlesector.css')) ? filemtime(public_path('assets/css/rapidcalc-circlesector.css')) : '111') }}">
<script type="module" src="{{ asset('assets/js/visuals/circlesector-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/circlesector-visual.js')) ? filemtime(public_path('assets/js/visuals/circlesector-visual.js')) : '111') }}"></script>
@endif
<!-- /RapidCalc CircleSector V111 -->
<!-- RapidCalc Paver V111 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'paver')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-paver.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-paver.css')) ? filemtime(public_path('assets/css/rapidcalc-paver.css')) : '111') }}">
<script type="module" src="{{ asset('assets/js/visuals/paver-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/paver-visual.js')) ? filemtime(public_path('assets/js/visuals/paver-visual.js')) : '111') }}"></script>
@endif
<!-- /RapidCalc Paver V111 -->
<!-- RapidCalc DensityConverter V111 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'densityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-densityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-densityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-densityconvert.css')) : '111') }}">
<script type="module" src="{{ asset('assets/js/visuals/densityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/densityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/densityconvert-visual.js')) : '111') }}"></script>
@endif
<!-- /RapidCalc DensityConverter V111 -->
<!-- RapidCalc SpringEnergy V111 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'springenergy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-springenergy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-springenergy.css')) ? filemtime(public_path('assets/css/rapidcalc-springenergy.css')) : '111') }}">
<script type="module" src="{{ asset('assets/js/visuals/springenergy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/springenergy-visual.js')) ? filemtime(public_path('assets/js/visuals/springenergy-visual.js')) : '111') }}"></script>
@endif
<!-- /RapidCalc SpringEnergy V111 -->
<!-- RapidCalc WinPercentage V111 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'winpercentage')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-winpercentage.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-winpercentage.css')) ? filemtime(public_path('assets/css/rapidcalc-winpercentage.css')) : '111') }}">
<script type="module" src="{{ asset('assets/js/visuals/winpercentage-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/winpercentage-visual.js')) ? filemtime(public_path('assets/js/visuals/winpercentage-visual.js')) : '111') }}"></script>
@endif
<!-- /RapidCalc WinPercentage V111 -->
<!-- RapidCalc Markup V112 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'markup')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-markup.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-markup.css')) ? filemtime(public_path('assets/css/rapidcalc-markup.css')) : '112') }}">
<script type="module" src="{{ asset('assets/js/visuals/markup-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/markup-visual.js')) ? filemtime(public_path('assets/js/visuals/markup-visual.js')) : '112') }}"></script>
@endif
<!-- /RapidCalc Markup V112 -->
<!-- RapidCalc Frustum V112 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'frustum')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-frustum.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-frustum.css')) ? filemtime(public_path('assets/css/rapidcalc-frustum.css')) : '112') }}">
<script type="module" src="{{ asset('assets/js/visuals/frustum-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/frustum-visual.js')) ? filemtime(public_path('assets/js/visuals/frustum-visual.js')) : '112') }}"></script>
@endif
<!-- /RapidCalc Frustum V112 -->
<!-- RapidCalc AngularVelocityConverter V112 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'angularvelocityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-angularvelocityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-angularvelocityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-angularvelocityconvert.css')) : '112') }}">
<script type="module" src="{{ asset('assets/js/visuals/angularvelocityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/angularvelocityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/angularvelocityconvert-visual.js')) : '112') }}"></script>
@endif
<!-- /RapidCalc AngularVelocityConverter V112 -->
<!-- RapidCalc CapacitorEnergy V112 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'capacitorenergy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-capacitorenergy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-capacitorenergy.css')) ? filemtime(public_path('assets/css/rapidcalc-capacitorenergy.css')) : '112') }}">
<script type="module" src="{{ asset('assets/js/visuals/capacitorenergy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/capacitorenergy-visual.js')) ? filemtime(public_path('assets/js/visuals/capacitorenergy-visual.js')) : '112') }}"></script>
@endif
<!-- /RapidCalc CapacitorEnergy V112 -->
<!-- RapidCalc PoolVolume V112 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'poolvolume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-poolvolume.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-poolvolume.css')) ? filemtime(public_path('assets/css/rapidcalc-poolvolume.css')) : '112') }}">
<script type="module" src="{{ asset('assets/js/visuals/poolvolume-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/poolvolume-visual.js')) ? filemtime(public_path('assets/js/visuals/poolvolume-visual.js')) : '112') }}"></script>
@endif
<!-- /RapidCalc PoolVolume V112 -->
<!-- RapidCalc ContributionMargin V113 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'contributionmargin')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-contributionmargin.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-contributionmargin.css')) ? filemtime(public_path('assets/css/rapidcalc-contributionmargin.css')) : '113') }}">
<script type="module" src="{{ asset('assets/js/visuals/contributionmargin-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/contributionmargin-visual.js')) ? filemtime(public_path('assets/js/visuals/contributionmargin-visual.js')) : '113') }}"></script>
@endif
<!-- /RapidCalc ContributionMargin V113 -->
<!-- RapidCalc RegularPolygon V113 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'regularpolygon')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-regularpolygon.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-regularpolygon.css')) ? filemtime(public_path('assets/css/rapidcalc-regularpolygon.css')) : '113') }}">
<script type="module" src="{{ asset('assets/js/visuals/regularpolygon-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/regularpolygon-visual.js')) ? filemtime(public_path('assets/js/visuals/regularpolygon-visual.js')) : '113') }}"></script>
@endif
<!-- /RapidCalc RegularPolygon V113 -->
<!-- RapidCalc ElectricChargeConverter V113 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'chargeconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-chargeconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-chargeconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-chargeconvert.css')) : '113') }}">
<script type="module" src="{{ asset('assets/js/visuals/chargeconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/chargeconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/chargeconvert-visual.js')) : '113') }}"></script>
@endif
<!-- /RapidCalc ElectricChargeConverter V113 -->
<!-- RapidCalc CentripetalAcceleration V113 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'centripetalacceleration')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-centripetalacceleration.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-centripetalacceleration.css')) ? filemtime(public_path('assets/css/rapidcalc-centripetalacceleration.css')) : '113') }}">
<script type="module" src="{{ asset('assets/js/visuals/centripetalacceleration-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/centripetalacceleration-visual.js')) ? filemtime(public_path('assets/js/visuals/centripetalacceleration-visual.js')) : '113') }}"></script>
@endif
<!-- /RapidCalc CentripetalAcceleration V113 -->
<!-- RapidCalc HorizontalTankVolume V113 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'horizontaltank')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-horizontaltank.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-horizontaltank.css')) ? filemtime(public_path('assets/css/rapidcalc-horizontaltank.css')) : '113') }}">
<script type="module" src="{{ asset('assets/js/visuals/horizontaltank-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/horizontaltank-visual.js')) ? filemtime(public_path('assets/js/visuals/horizontaltank-visual.js')) : '113') }}"></script>
@endif
<!-- /RapidCalc HorizontalTankVolume V113 -->
<!-- RapidCalc StraightLineDepreciation V114 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'straightlinedepreciation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-straightlinedepreciation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-straightlinedepreciation.css')) ? filemtime(public_path('assets/css/rapidcalc-straightlinedepreciation.css')) : '114') }}">
<script type="module" src="{{ asset('assets/js/visuals/straightlinedepreciation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/straightlinedepreciation-visual.js')) ? filemtime(public_path('assets/js/visuals/straightlinedepreciation-visual.js')) : '114') }}"></script>
@endif
<!-- /RapidCalc StraightLineDepreciation V114 -->
<!-- RapidCalc Parallelogram V114 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'parallelogram')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-parallelogram.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-parallelogram.css')) ? filemtime(public_path('assets/css/rapidcalc-parallelogram.css')) : '114') }}">
<script type="module" src="{{ asset('assets/js/visuals/parallelogram-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/parallelogram-visual.js')) ? filemtime(public_path('assets/js/visuals/parallelogram-visual.js')) : '114') }}"></script>
@endif
<!-- /RapidCalc Parallelogram V114 -->
<!-- RapidCalc PowerConverter V114 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'powerconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-powerconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-powerconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-powerconvert.css')) : '114') }}">
<script type="module" src="{{ asset('assets/js/visuals/powerconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/powerconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/powerconvert-visual.js')) : '114') }}"></script>
@endif
<!-- /RapidCalc PowerConverter V114 -->
<!-- RapidCalc HydrostaticPressure V114 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'hydrostaticpressure')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-hydrostaticpressure.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-hydrostaticpressure.css')) ? filemtime(public_path('assets/css/rapidcalc-hydrostaticpressure.css')) : '114') }}">
<script type="module" src="{{ asset('assets/js/visuals/hydrostaticpressure-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/hydrostaticpressure-visual.js')) ? filemtime(public_path('assets/js/visuals/hydrostaticpressure-visual.js')) : '114') }}"></script>
@endif
<!-- /RapidCalc HydrostaticPressure V114 -->
<!-- RapidCalc BattingStrikeRate V114 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'battingstrikerate')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-battingstrikerate.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-battingstrikerate.css')) ? filemtime(public_path('assets/css/rapidcalc-battingstrikerate.css')) : '114') }}">
<script type="module" src="{{ asset('assets/js/visuals/battingstrikerate-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/battingstrikerate-visual.js')) ? filemtime(public_path('assets/js/visuals/battingstrikerate-visual.js')) : '114') }}"></script>
@endif
<!-- /RapidCalc BattingStrikeRate V114 -->
<!-- RapidCalc InventoryTurnover V115 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'inventoryturnover')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-inventoryturnover.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-inventoryturnover.css')) ? filemtime(public_path('assets/css/rapidcalc-inventoryturnover.css')) : '115') }}">
<script type="module" src="{{ asset('assets/js/visuals/inventoryturnover-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/inventoryturnover-visual.js')) ? filemtime(public_path('assets/js/visuals/inventoryturnover-visual.js')) : '115') }}"></script>
@endif
<!-- /RapidCalc InventoryTurnover V115 -->
<!-- RapidCalc Annulus V115 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'annulus')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-annulus.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-annulus.css')) ? filemtime(public_path('assets/css/rapidcalc-annulus.css')) : '115') }}">
<script type="module" src="{{ asset('assets/js/visuals/annulus-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/annulus-visual.js')) ? filemtime(public_path('assets/js/visuals/annulus-visual.js')) : '115') }}"></script>
@endif
<!-- /RapidCalc Annulus V115 -->
<!-- RapidCalc DynamicViscosityConverter V115 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'viscosityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-viscosityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-viscosityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-viscosityconvert.css')) : '115') }}">
<script type="module" src="{{ asset('assets/js/visuals/viscosityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/viscosityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/viscosityconvert-visual.js')) : '115') }}"></script>
@endif
<!-- /RapidCalc DynamicViscosityConverter V115 -->
<!-- RapidCalc ReynoldsNumber V115 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'reynolds')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-reynolds.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-reynolds.css')) ? filemtime(public_path('assets/css/rapidcalc-reynolds.css')) : '115') }}">
<script type="module" src="{{ asset('assets/js/visuals/reynolds-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/reynolds-visual.js')) ? filemtime(public_path('assets/js/visuals/reynolds-visual.js')) : '115') }}"></script>
@endif
<!-- /RapidCalc ReynoldsNumber V115 -->
<!-- RapidCalc BowlingEconomy V115 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bowlingeconomy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bowlingeconomy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bowlingeconomy.css')) ? filemtime(public_path('assets/css/rapidcalc-bowlingeconomy.css')) : '115') }}">
<script type="module" src="{{ asset('assets/js/visuals/bowlingeconomy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bowlingeconomy-visual.js')) ? filemtime(public_path('assets/js/visuals/bowlingeconomy-visual.js')) : '115') }}"></script>
@endif
<!-- /RapidCalc BowlingEconomy V115 -->
<!-- RapidCalc AssetTurnover V116 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'assetturnover')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-assetturnover.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-assetturnover.css')) ? filemtime(public_path('assets/css/rapidcalc-assetturnover.css')) : '116') }}">
<script type="module" src="{{ asset('assets/js/visuals/assetturnover-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/assetturnover-visual.js')) ? filemtime(public_path('assets/js/visuals/assetturnover-visual.js')) : '116') }}"></script>
@endif
<!-- /RapidCalc AssetTurnover V116 -->
<!-- RapidCalc EllipsoidVolume V116 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'ellipsoid')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-ellipsoid.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-ellipsoid.css')) ? filemtime(public_path('assets/css/rapidcalc-ellipsoid.css')) : '116') }}">
<script type="module" src="{{ asset('assets/js/visuals/ellipsoid-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/ellipsoid-visual.js')) ? filemtime(public_path('assets/js/visuals/ellipsoid-visual.js')) : '116') }}"></script>
@endif
<!-- /RapidCalc EllipsoidVolume V116 -->
<!-- RapidCalc ElectricCurrentConverter V116 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'currentconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-currentconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-currentconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-currentconvert.css')) : '116') }}">
<script type="module" src="{{ asset('assets/js/visuals/currentconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/currentconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/currentconvert-visual.js')) : '116') }}"></script>
@endif
<!-- /RapidCalc ElectricCurrentConverter V116 -->
<!-- RapidCalc LinearThermalExpansion V116 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'thermalexpansion')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-thermalexpansion.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-thermalexpansion.css')) ? filemtime(public_path('assets/css/rapidcalc-thermalexpansion.css')) : '116') }}">
<script type="module" src="{{ asset('assets/js/visuals/thermalexpansion-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/thermalexpansion-visual.js')) ? filemtime(public_path('assets/js/visuals/thermalexpansion-visual.js')) : '116') }}"></script>
@endif
<!-- /RapidCalc LinearThermalExpansion V116 -->
<!-- RapidCalc BowlingAverage V116 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bowlingaverage')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bowlingaverage.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bowlingaverage.css')) ? filemtime(public_path('assets/css/rapidcalc-bowlingaverage.css')) : '116') }}">
<script type="module" src="{{ asset('assets/js/visuals/bowlingaverage-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bowlingaverage-visual.js')) ? filemtime(public_path('assets/js/visuals/bowlingaverage-visual.js')) : '116') }}"></script>
@endif
<!-- /RapidCalc BowlingAverage V116 -->
<!-- RapidCalc QuickRatio V117 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'quickratio')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-quickratio.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-quickratio.css')) ? filemtime(public_path('assets/css/rapidcalc-quickratio.css')) : '117') }}">
<script type="module" src="{{ asset('assets/js/visuals/quickratio-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/quickratio-visual.js')) ? filemtime(public_path('assets/js/visuals/quickratio-visual.js')) : '117') }}"></script>
@endif
<!-- /RapidCalc QuickRatio V117 -->
<!-- RapidCalc Rhombus V118 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rhombus')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rhombus.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rhombus.css')) ? filemtime(public_path('assets/css/rapidcalc-rhombus.css')) : '118') }}">
<script type="module" src="{{ asset('assets/js/visuals/rhombus-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rhombus-visual.js')) ? filemtime(public_path('assets/js/visuals/rhombus-visual.js')) : '118') }}"></script>
@endif
<!-- /RapidCalc Rhombus V118 -->
<!-- RapidCalc VoltageConverter V118 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'voltageconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-voltageconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-voltageconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-voltageconvert.css')) : '118') }}">
<script type="module" src="{{ asset('assets/js/visuals/voltageconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/voltageconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/voltageconvert-visual.js')) : '118') }}"></script>
@endif
<!-- /RapidCalc VoltageConverter V118 -->
<!-- RapidCalc CapacitorCombination V118 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'capacitorcombination')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-capacitorcombination.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-capacitorcombination.css')) ? filemtime(public_path('assets/css/rapidcalc-capacitorcombination.css')) : '118') }}">
<script type="module" src="{{ asset('assets/js/visuals/capacitorcombination-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/capacitorcombination-visual.js')) ? filemtime(public_path('assets/js/visuals/capacitorcombination-visual.js')) : '118') }}"></script>
@endif
<!-- /RapidCalc CapacitorCombination V118 -->
<!-- RapidCalc BowlingStrikeRate V118 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bowlingstrikerate')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bowlingstrikerate.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bowlingstrikerate.css')) ? filemtime(public_path('assets/css/rapidcalc-bowlingstrikerate.css')) : '118') }}">
<script type="module" src="{{ asset('assets/js/visuals/bowlingstrikerate-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bowlingstrikerate-visual.js')) ? filemtime(public_path('assets/js/visuals/bowlingstrikerate-visual.js')) : '118') }}"></script>
@endif
<!-- /RapidCalc BowlingStrikeRate V118 -->
<!-- RapidCalc Sod V118 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sod')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sod.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sod.css')) ? filemtime(public_path('assets/css/rapidcalc-sod.css')) : '118') }}">
<script type="module" src="{{ asset('assets/js/visuals/sod-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sod-visual.js')) ? filemtime(public_path('assets/js/visuals/sod-visual.js')) : '118') }}"></script>
@endif
<!-- /RapidCalc Sod V118 -->
<!-- RapidCalc ReceivablesTurnover V119 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'receivablesturnover')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-receivablesturnover.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-receivablesturnover.css')) ? filemtime(public_path('assets/css/rapidcalc-receivablesturnover.css')) : '119') }}">
<script type="module" src="{{ asset('assets/js/visuals/receivablesturnover-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/receivablesturnover-visual.js')) ? filemtime(public_path('assets/js/visuals/receivablesturnover-visual.js')) : '119') }}"></script>
@endif
<!-- /RapidCalc ReceivablesTurnover V119 -->
<!-- RapidCalc DotProduct V119 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'dotproduct')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-dotproduct.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-dotproduct.css')) ? filemtime(public_path('assets/css/rapidcalc-dotproduct.css')) : '119') }}">
<script type="module" src="{{ asset('assets/js/visuals/dotproduct-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/dotproduct-visual.js')) ? filemtime(public_path('assets/js/visuals/dotproduct-visual.js')) : '119') }}"></script>
@endif
<!-- /RapidCalc DotProduct V119 -->
<!-- RapidCalc ElectricalResistanceConverter V119 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'resistanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-resistanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-resistanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-resistanceconvert.css')) : '119') }}">
<script type="module" src="{{ asset('assets/js/visuals/resistanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/resistanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/resistanceconvert-visual.js')) : '119') }}"></script>
@endif
<!-- /RapidCalc ElectricalResistanceConverter V119 -->
<!-- RapidCalc ResistorCombination V119 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'resistorcombination')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-resistorcombination.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-resistorcombination.css')) ? filemtime(public_path('assets/css/rapidcalc-resistorcombination.css')) : '119') }}">
<script type="module" src="{{ asset('assets/js/visuals/resistorcombination-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/resistorcombination-visual.js')) ? filemtime(public_path('assets/js/visuals/resistorcombination-visual.js')) : '119') }}"></script>
@endif
<!-- /RapidCalc ResistorCombination V119 -->
<!-- RapidCalc Carpet V119 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'carpet')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-carpet.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-carpet.css')) ? filemtime(public_path('assets/css/rapidcalc-carpet.css')) : '119') }}">
<script type="module" src="{{ asset('assets/js/visuals/carpet-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/carpet-visual.js')) ? filemtime(public_path('assets/js/visuals/carpet-visual.js')) : '119') }}"></script>
@endif
<!-- /RapidCalc Carpet V119 -->
<!-- RapidCalc FourOhOneK V120 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'fourohonek')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-fourohonek.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-fourohonek.css')) ? filemtime(public_path('assets/css/rapidcalc-fourohonek.css')) : '120') }}">
<script type="module" src="{{ asset('assets/js/visuals/fourohonek-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/fourohonek-visual.js')) ? filemtime(public_path('assets/js/visuals/fourohonek-visual.js')) : '120') }}"></script>
@endif
<!-- /RapidCalc FourOhOneK V120 -->
<!-- RapidCalc CrossProduct V120 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'crossproduct')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-crossproduct.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-crossproduct.css')) ? filemtime(public_path('assets/css/rapidcalc-crossproduct.css')) : '120') }}">
<script type="module" src="{{ asset('assets/js/visuals/crossproduct-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/crossproduct-visual.js')) ? filemtime(public_path('assets/js/visuals/crossproduct-visual.js')) : '120') }}"></script>
@endif
<!-- /RapidCalc CrossProduct V120 -->
<!-- RapidCalc CapacitanceConverter V120 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'capacitanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-capacitanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-capacitanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-capacitanceconvert.css')) : '120') }}">
<script type="module" src="{{ asset('assets/js/visuals/capacitanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/capacitanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/capacitanceconvert-visual.js')) : '120') }}"></script>
@endif
<!-- /RapidCalc CapacitanceConverter V120 -->
<!-- RapidCalc InductorEnergy V120 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'inductorenergy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-inductorenergy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-inductorenergy.css')) ? filemtime(public_path('assets/css/rapidcalc-inductorenergy.css')) : '120') }}">
<script type="module" src="{{ asset('assets/js/visuals/inductorenergy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/inductorenergy-visual.js')) ? filemtime(public_path('assets/js/visuals/inductorenergy-visual.js')) : '120') }}"></script>
@endif
<!-- /RapidCalc InductorEnergy V120 -->
<!-- RapidCalc PrintingCost V120 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'printingcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-printingcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-printingcost.css')) ? filemtime(public_path('assets/css/rapidcalc-printingcost.css')) : '120') }}">
<script type="module" src="{{ asset('assets/js/visuals/printingcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/printingcost-visual.js')) ? filemtime(public_path('assets/js/visuals/printingcost-visual.js')) : '120') }}"></script>
@endif
<!-- /RapidCalc PrintingCost V120 -->
<!-- RapidCalc WorkingCapital V121 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'workingcapital')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-workingcapital.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-workingcapital.css')) ? filemtime(public_path('assets/css/rapidcalc-workingcapital.css')) : '121') }}">
<script type="module" src="{{ asset('assets/js/visuals/workingcapital-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/workingcapital-visual.js')) ? filemtime(public_path('assets/js/visuals/workingcapital-visual.js')) : '121') }}"></script>
@endif
<!-- /RapidCalc WorkingCapital V121 -->
<!-- RapidCalc MatrixDeterminant V121 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixdeterminant')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixdeterminant.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixdeterminant.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixdeterminant.css')) : '121') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixdeterminant-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixdeterminant-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixdeterminant-visual.js')) : '121') }}"></script>
@endif
<!-- /RapidCalc MatrixDeterminant V121 -->
<!-- RapidCalc InductanceConverter V121 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'inductanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-inductanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-inductanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-inductanceconvert.css')) : '121') }}">
<script type="module" src="{{ asset('assets/js/visuals/inductanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/inductanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/inductanceconvert-visual.js')) : '121') }}"></script>
@endif
<!-- /RapidCalc InductanceConverter V121 -->
<!-- RapidCalc FrequencyPeriod V121 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'frequencyperiod')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-frequencyperiod.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-frequencyperiod.css')) ? filemtime(public_path('assets/css/rapidcalc-frequencyperiod.css')) : '121') }}">
<script type="module" src="{{ asset('assets/js/visuals/frequencyperiod-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/frequencyperiod-visual.js')) ? filemtime(public_path('assets/js/visuals/frequencyperiod-visual.js')) : '121') }}"></script>
@endif
<!-- /RapidCalc FrequencyPeriod V121 -->
<!-- RapidCalc Stair V121 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'stair')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-stair.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-stair.css')) ? filemtime(public_path('assets/css/rapidcalc-stair.css')) : '121') }}">
<script type="module" src="{{ asset('assets/js/visuals/stair-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/stair-visual.js')) ? filemtime(public_path('assets/js/visuals/stair-visual.js')) : '121') }}"></script>
@endif
<!-- /RapidCalc Stair V121 -->
<!-- RapidCalc LoanToValue V122 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'loantovalue')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-loantovalue.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-loantovalue.css')) ? filemtime(public_path('assets/css/rapidcalc-loantovalue.css')) : '122') }}">
<script type="module" src="{{ asset('assets/js/visuals/loantovalue-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/loantovalue-visual.js')) ? filemtime(public_path('assets/js/visuals/loantovalue-visual.js')) : '122') }}"></script>
@endif
<!-- /RapidCalc LoanToValue V122 -->
<!-- RapidCalc MatrixInverse V122 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixinverse')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixinverse.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixinverse.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixinverse.css')) : '122') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixinverse-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixinverse-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixinverse-visual.js')) : '122') }}"></script>
@endif
<!-- /RapidCalc MatrixInverse V122 -->
<!-- RapidCalc ElectricConductanceConverter V122 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'conductanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-conductanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-conductanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-conductanceconvert.css')) : '122') }}">
<script type="module" src="{{ asset('assets/js/visuals/conductanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/conductanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/conductanceconvert-visual.js')) : '122') }}"></script>
@endif
<!-- /RapidCalc ElectricConductanceConverter V122 -->
<!-- RapidCalc SpeedOfSound V122 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'speedofsound')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-speedofsound.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-speedofsound.css')) ? filemtime(public_path('assets/css/rapidcalc-speedofsound.css')) : '122') }}">
<script type="module" src="{{ asset('assets/js/visuals/speedofsound-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/speedofsound-visual.js')) ? filemtime(public_path('assets/js/visuals/speedofsound-visual.js')) : '122') }}"></script>
@endif
<!-- /RapidCalc SpeedOfSound V122 -->
<!-- RapidCalc WallpaperCost V122 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'wallpapercost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-wallpapercost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-wallpapercost.css')) ? filemtime(public_path('assets/css/rapidcalc-wallpapercost.css')) : '122') }}">
<script type="module" src="{{ asset('assets/js/visuals/wallpapercost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/wallpapercost-visual.js')) ? filemtime(public_path('assets/js/visuals/wallpapercost-visual.js')) : '122') }}"></script>
@endif
<!-- /RapidCalc WallpaperCost V122 -->
<!-- RapidCalc CashRatio V123 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'cashratio')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-cashratio.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-cashratio.css')) ? filemtime(public_path('assets/css/rapidcalc-cashratio.css')) : '123') }}">
<script type="module" src="{{ asset('assets/js/visuals/cashratio-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/cashratio-visual.js')) ? filemtime(public_path('assets/js/visuals/cashratio-visual.js')) : '123') }}"></script>
@endif
<!-- /RapidCalc CashRatio V123 -->
<!-- RapidCalc MatrixMultiplication V123 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixmultiply')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixmultiply.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixmultiply.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixmultiply.css')) : '123') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixmultiply-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixmultiply-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixmultiply-visual.js')) : '123') }}"></script>
@endif
<!-- /RapidCalc MatrixMultiplication V123 -->
<!-- RapidCalc ThermalConductivityConverter V123 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'thermalconductivityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-thermalconductivityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-thermalconductivityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-thermalconductivityconvert.css')) : '123') }}">
<script type="module" src="{{ asset('assets/js/visuals/thermalconductivityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/thermalconductivityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/thermalconductivityconvert-visual.js')) : '123') }}"></script>
@endif
<!-- /RapidCalc ThermalConductivityConverter V123 -->
<!-- RapidCalc PendulumPeriod V123 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pendulumperiod')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pendulumperiod.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pendulumperiod.css')) ? filemtime(public_path('assets/css/rapidcalc-pendulumperiod.css')) : '123') }}">
<script type="module" src="{{ asset('assets/js/visuals/pendulumperiod-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pendulumperiod-visual.js')) ? filemtime(public_path('assets/js/visuals/pendulumperiod-visual.js')) : '123') }}"></script>
@endif
<!-- /RapidCalc PendulumPeriod V123 -->
<!-- RapidCalc ConcreteCost V123 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'concretecost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-concretecost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-concretecost.css')) ? filemtime(public_path('assets/css/rapidcalc-concretecost.css')) : '123') }}">
<script type="module" src="{{ asset('assets/js/visuals/concretecost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/concretecost-visual.js')) ? filemtime(public_path('assets/js/visuals/concretecost-visual.js')) : '123') }}"></script>
@endif
<!-- /RapidCalc ConcreteCost V123 -->
<!-- RapidCalc ReturnOnAssets V127 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'returnonassets')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-returnonassets.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-returnonassets.css')) ? filemtime(public_path('assets/css/rapidcalc-returnonassets.css')) : '127') }}">
<script type="module" src="{{ asset('assets/js/visuals/returnonassets-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/returnonassets-visual.js')) ? filemtime(public_path('assets/js/visuals/returnonassets-visual.js')) : '127') }}"></script>
@endif
<!-- /RapidCalc ReturnOnAssets V127 -->
<!-- RapidCalc MatrixTranspose V127 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixtranspose')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixtranspose.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixtranspose.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixtranspose.css')) : '127') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixtranspose-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixtranspose-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixtranspose-visual.js')) : '127') }}"></script>
@endif
<!-- /RapidCalc MatrixTranspose V127 -->
<!-- RapidCalc MagneticFluxConverter V127 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'magneticfluxconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-magneticfluxconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-magneticfluxconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-magneticfluxconvert.css')) : '127') }}">
<script type="module" src="{{ asset('assets/js/visuals/magneticfluxconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/magneticfluxconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/magneticfluxconvert-visual.js')) : '127') }}"></script>
@endif
<!-- /RapidCalc MagneticFluxConverter V127 -->
<!-- RapidCalc IdealTransformer V127 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'idealtransformer')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-idealtransformer.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-idealtransformer.css')) ? filemtime(public_path('assets/css/rapidcalc-idealtransformer.css')) : '127') }}">
<script type="module" src="{{ asset('assets/js/visuals/idealtransformer-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/idealtransformer-visual.js')) ? filemtime(public_path('assets/js/visuals/idealtransformer-visual.js')) : '127') }}"></script>
@endif
<!-- /RapidCalc IdealTransformer V127 -->
<!-- RapidCalc LumberCost V127 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'lumbercost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-lumbercost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-lumbercost.css')) ? filemtime(public_path('assets/css/rapidcalc-lumbercost.css')) : '127') }}">
<script type="module" src="{{ asset('assets/js/visuals/lumbercost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/lumbercost-visual.js')) ? filemtime(public_path('assets/js/visuals/lumbercost-visual.js')) : '127') }}"></script>
@endif
<!-- /RapidCalc LumberCost V127 -->
<!-- RapidCalc ReturnOnEquity V128 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'returnonequity')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-returnonequity.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-returnonequity.css')) ? filemtime(public_path('assets/css/rapidcalc-returnonequity.css')) : '128') }}">
<script type="module" src="{{ asset('assets/js/visuals/returnonequity-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/returnonequity-visual.js')) ? filemtime(public_path('assets/js/visuals/returnonequity-visual.js')) : '128') }}"></script>
@endif
<!-- /RapidCalc ReturnOnEquity V128 -->
<!-- RapidCalc MatrixScalarMultiplication V128 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixscalar')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixscalar.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixscalar.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixscalar.css')) : '128') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixscalar-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixscalar-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixscalar-visual.js')) : '128') }}"></script>
@endif
<!-- /RapidCalc MatrixScalarMultiplication V128 -->
<!-- RapidCalc MagneticFluxDensityConverter V128 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'magneticdensityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-magneticdensityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-magneticdensityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-magneticdensityconvert.css')) : '128') }}">
<script type="module" src="{{ asset('assets/js/visuals/magneticdensityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/magneticdensityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/magneticdensityconvert-visual.js')) : '128') }}"></script>
@endif
<!-- /RapidCalc MagneticFluxDensityConverter V128 -->
<!-- RapidCalc EscapeVelocity V128 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'escapevelocity')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-escapevelocity.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-escapevelocity.css')) ? filemtime(public_path('assets/css/rapidcalc-escapevelocity.css')) : '128') }}">
<script type="module" src="{{ asset('assets/js/visuals/escapevelocity-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/escapevelocity-visual.js')) ? filemtime(public_path('assets/js/visuals/escapevelocity-visual.js')) : '128') }}"></script>
@endif
<!-- /RapidCalc EscapeVelocity V128 -->
<!-- RapidCalc FenceCost V128 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'fencecost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-fencecost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-fencecost.css')) ? filemtime(public_path('assets/css/rapidcalc-fencecost.css')) : '128') }}">
<script type="module" src="{{ asset('assets/js/visuals/fencecost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/fencecost-visual.js')) ? filemtime(public_path('assets/js/visuals/fencecost-visual.js')) : '128') }}"></script>
@endif
<!-- /RapidCalc FenceCost V128 -->
<!-- RapidCalc DividendPayout V129 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'dividendpayout')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-dividendpayout.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-dividendpayout.css')) ? filemtime(public_path('assets/css/rapidcalc-dividendpayout.css')) : '129') }}">
<script type="module" src="{{ asset('assets/js/visuals/dividendpayout-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/dividendpayout-visual.js')) ? filemtime(public_path('assets/js/visuals/dividendpayout-visual.js')) : '129') }}"></script>
@endif
<!-- /RapidCalc DividendPayout V129 -->
<!-- RapidCalc MatrixTrace V129 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixtrace')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixtrace.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixtrace.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixtrace.css')) : '129') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixtrace-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixtrace-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixtrace-visual.js')) : '129') }}"></script>
@endif
<!-- /RapidCalc MatrixTrace V129 -->
<!-- RapidCalc ElectricFieldConverter V129 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'electricfieldconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-electricfieldconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-electricfieldconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-electricfieldconvert.css')) : '129') }}">
<script type="module" src="{{ asset('assets/js/visuals/electricfieldconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/electricfieldconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/electricfieldconvert-visual.js')) : '129') }}"></script>
@endif
<!-- /RapidCalc ElectricFieldConverter V129 -->
<!-- RapidCalc DeBroglieWavelength V129 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'debroglie')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-debroglie.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-debroglie.css')) ? filemtime(public_path('assets/css/rapidcalc-debroglie.css')) : '129') }}">
<script type="module" src="{{ asset('assets/js/visuals/debroglie-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/debroglie-visual.js')) ? filemtime(public_path('assets/js/visuals/debroglie-visual.js')) : '129') }}"></script>
@endif
<!-- /RapidCalc DeBroglieWavelength V129 -->
<!-- RapidCalc PaintCost V129 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'paintcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-paintcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-paintcost.css')) ? filemtime(public_path('assets/css/rapidcalc-paintcost.css')) : '129') }}">
<script type="module" src="{{ asset('assets/js/visuals/paintcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/paintcost-visual.js')) ? filemtime(public_path('assets/js/visuals/paintcost-visual.js')) : '129') }}"></script>
@endif
<!-- /RapidCalc PaintCost V129 -->
<!-- RapidCalc EarningsPerShare V130 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'eps')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-eps.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-eps.css')) ? filemtime(public_path('assets/css/rapidcalc-eps.css')) : '130') }}">
<script type="module" src="{{ asset('assets/js/visuals/eps-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/eps-visual.js')) ? filemtime(public_path('assets/js/visuals/eps-visual.js')) : '130') }}"></script>
@endif
<!-- /RapidCalc EarningsPerShare V130 -->
<!-- RapidCalc HarmonicMean V130 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'harmonicmean')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-harmonicmean.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-harmonicmean.css')) ? filemtime(public_path('assets/css/rapidcalc-harmonicmean.css')) : '130') }}">
<script type="module" src="{{ asset('assets/js/visuals/harmonicmean-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/harmonicmean-visual.js')) ? filemtime(public_path('assets/js/visuals/harmonicmean-visual.js')) : '130') }}"></script>
@endif
<!-- /RapidCalc HarmonicMean V130 -->
<!-- RapidCalc KinematicViscosityConverter V130 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'kinematicviscosityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-kinematicviscosityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-kinematicviscosityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-kinematicviscosityconvert.css')) : '130') }}">
<script type="module" src="{{ asset('assets/js/visuals/kinematicviscosityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/kinematicviscosityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/kinematicviscosityconvert-visual.js')) : '130') }}"></script>
@endif
<!-- /RapidCalc KinematicViscosityConverter V130 -->
<!-- RapidCalc OrbitalVelocity V130 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'orbitalvelocity')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-orbitalvelocity.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-orbitalvelocity.css')) ? filemtime(public_path('assets/css/rapidcalc-orbitalvelocity.css')) : '130') }}">
<script type="module" src="{{ asset('assets/js/visuals/orbitalvelocity-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/orbitalvelocity-visual.js')) ? filemtime(public_path('assets/js/visuals/orbitalvelocity-visual.js')) : '130') }}"></script>
@endif
<!-- /RapidCalc OrbitalVelocity V130 -->
<!-- RapidCalc ConcreteBag V130 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'concretebag')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-concretebag.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-concretebag.css')) ? filemtime(public_path('assets/css/rapidcalc-concretebag.css')) : '130') }}">
<script type="module" src="{{ asset('assets/js/visuals/concretebag-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/concretebag-visual.js')) ? filemtime(public_path('assets/js/visuals/concretebag-visual.js')) : '130') }}"></script>
@endif
<!-- /RapidCalc ConcreteBag V130 -->
<!-- RapidCalc BookValuePerShare V131 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'bookvaluepershare')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-bookvaluepershare.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-bookvaluepershare.css')) ? filemtime(public_path('assets/css/rapidcalc-bookvaluepershare.css')) : '131') }}">
<script type="module" src="{{ asset('assets/js/visuals/bookvaluepershare-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/bookvaluepershare-visual.js')) ? filemtime(public_path('assets/js/visuals/bookvaluepershare-visual.js')) : '131') }}"></script>
@endif
<!-- /RapidCalc BookValuePerShare V131 -->
<!-- RapidCalc RootMeanSquare V131 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rootmeansquare')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rootmeansquare.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rootmeansquare.css')) ? filemtime(public_path('assets/css/rapidcalc-rootmeansquare.css')) : '131') }}">
<script type="module" src="{{ asset('assets/js/visuals/rootmeansquare-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rootmeansquare-visual.js')) ? filemtime(public_path('assets/js/visuals/rootmeansquare-visual.js')) : '131') }}"></script>
@endif
<!-- /RapidCalc RootMeanSquare V131 -->
<!-- RapidCalc SurfaceTensionConverter V131 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'surfacetensionconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-surfacetensionconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-surfacetensionconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-surfacetensionconvert.css')) : '131') }}">
<script type="module" src="{{ asset('assets/js/visuals/surfacetensionconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/surfacetensionconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/surfacetensionconvert-visual.js')) : '131') }}"></script>
@endif
<!-- /RapidCalc SurfaceTensionConverter V131 -->
<!-- RapidCalc PhotonEnergy V131 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'photonenergy')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-photonenergy.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-photonenergy.css')) ? filemtime(public_path('assets/css/rapidcalc-photonenergy.css')) : '131') }}">
<script type="module" src="{{ asset('assets/js/visuals/photonenergy-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/photonenergy-visual.js')) ? filemtime(public_path('assets/js/visuals/photonenergy-visual.js')) : '131') }}"></script>
@endif
<!-- /RapidCalc PhotonEnergy V131 -->
<!-- RapidCalc Sealant V131 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'sealant')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-sealant.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-sealant.css')) ? filemtime(public_path('assets/css/rapidcalc-sealant.css')) : '131') }}">
<script type="module" src="{{ asset('assets/js/visuals/sealant-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/sealant-visual.js')) ? filemtime(public_path('assets/js/visuals/sealant-visual.js')) : '131') }}"></script>
@endif
<!-- /RapidCalc Sealant V131 -->
<!-- RapidCalc PriceToBook V132 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pricetobook')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pricetobook.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pricetobook.css')) ? filemtime(public_path('assets/css/rapidcalc-pricetobook.css')) : '132') }}">
<script type="module" src="{{ asset('assets/js/visuals/pricetobook-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pricetobook-visual.js')) ? filemtime(public_path('assets/js/visuals/pricetobook-visual.js')) : '132') }}"></script>
@endif
<!-- /RapidCalc PriceToBook V132 -->
<!-- RapidCalc VectorAddition V132 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'vectoradd')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-vectoradd.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-vectoradd.css')) ? filemtime(public_path('assets/css/rapidcalc-vectoradd.css')) : '132') }}">
<script type="module" src="{{ asset('assets/js/visuals/vectoradd-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/vectoradd-visual.js')) ? filemtime(public_path('assets/js/visuals/vectoradd-visual.js')) : '132') }}"></script>
@endif
<!-- /RapidCalc VectorAddition V132 -->
<!-- RapidCalc ElectricalResistivityConverter V132 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'resistivityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-resistivityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-resistivityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-resistivityconvert.css')) : '132') }}">
<script type="module" src="{{ asset('assets/js/visuals/resistivityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/resistivityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/resistivityconvert-visual.js')) : '132') }}"></script>
@endif
<!-- /RapidCalc ElectricalResistivityConverter V132 -->
<!-- RapidCalc SnellsLaw V132 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'snellslaw')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-snellslaw.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-snellslaw.css')) ? filemtime(public_path('assets/css/rapidcalc-snellslaw.css')) : '132') }}">
<script type="module" src="{{ asset('assets/js/visuals/snellslaw-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/snellslaw-visual.js')) ? filemtime(public_path('assets/js/visuals/snellslaw-visual.js')) : '132') }}"></script>
@endif
<!-- /RapidCalc SnellsLaw V132 -->
<!-- RapidCalc RoofingCost V132 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'roofingcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-roofingcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-roofingcost.css')) ? filemtime(public_path('assets/css/rapidcalc-roofingcost.css')) : '132') }}">
<script type="module" src="{{ asset('assets/js/visuals/roofingcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/roofingcost-visual.js')) ? filemtime(public_path('assets/js/visuals/roofingcost-visual.js')) : '132') }}"></script>
@endif
<!-- /RapidCalc RoofingCost V132 -->
<!-- RapidCalc PriceToEarnings V133 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pricetoearnings')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pricetoearnings.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pricetoearnings.css')) ? filemtime(public_path('assets/css/rapidcalc-pricetoearnings.css')) : '133') }}">
<script type="module" src="{{ asset('assets/js/visuals/pricetoearnings-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pricetoearnings-visual.js')) ? filemtime(public_path('assets/js/visuals/pricetoearnings-visual.js')) : '133') }}"></script>
@endif
<!-- /RapidCalc PriceToEarnings V133 -->
<!-- RapidCalc GeometricMean V133 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'geometricmean')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-geometricmean.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-geometricmean.css')) ? filemtime(public_path('assets/css/rapidcalc-geometricmean.css')) : '133') }}">
<script type="module" src="{{ asset('assets/js/visuals/geometricmean-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/geometricmean-visual.js')) ? filemtime(public_path('assets/js/visuals/geometricmean-visual.js')) : '133') }}"></script>
@endif
<!-- /RapidCalc GeometricMean V133 -->
<!-- RapidCalc ElectricalConductivityConverter V133 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'conductivityconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-conductivityconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-conductivityconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-conductivityconvert.css')) : '133') }}">
<script type="module" src="{{ asset('assets/js/visuals/conductivityconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/conductivityconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/conductivityconvert-visual.js')) : '133') }}"></script>
@endif
<!-- /RapidCalc ElectricalConductivityConverter V133 -->
<!-- RapidCalc CapacitiveReactance V133 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'capacitivereactance')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-capacitivereactance.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-capacitivereactance.css')) ? filemtime(public_path('assets/css/rapidcalc-capacitivereactance.css')) : '133') }}">
<script type="module" src="{{ asset('assets/js/visuals/capacitivereactance-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/capacitivereactance-visual.js')) ? filemtime(public_path('assets/js/visuals/capacitivereactance-visual.js')) : '133') }}"></script>
@endif
<!-- /RapidCalc CapacitiveReactance V133 -->
<!-- RapidCalc DrywallCost V133 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'drywallcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-drywallcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-drywallcost.css')) ? filemtime(public_path('assets/css/rapidcalc-drywallcost.css')) : '133') }}">
<script type="module" src="{{ asset('assets/js/visuals/drywallcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/drywallcost-visual.js')) ? filemtime(public_path('assets/js/visuals/drywallcost-visual.js')) : '133') }}"></script>
@endif
<!-- /RapidCalc DrywallCost V133 -->
<!-- RapidCalc ROIC V134 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'roic')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-roic.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-roic.css')) ? filemtime(public_path('assets/css/rapidcalc-roic.css')) : '134') }}">
<script type="module" src="{{ asset('assets/js/visuals/roic-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/roic-visual.js')) ? filemtime(public_path('assets/js/visuals/roic-visual.js')) : '134') }}"></script>
@endif
<!-- /RapidCalc ROIC V134 -->
<!-- RapidCalc CoefficientVariation V134 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'coefficientvariation')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-coefficientvariation.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-coefficientvariation.css')) ? filemtime(public_path('assets/css/rapidcalc-coefficientvariation.css')) : '134') }}">
<script type="module" src="{{ asset('assets/js/visuals/coefficientvariation-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/coefficientvariation-visual.js')) ? filemtime(public_path('assets/js/visuals/coefficientvariation-visual.js')) : '134') }}"></script>
@endif
<!-- /RapidCalc CoefficientVariation V134 -->
<!-- RapidCalc HeatFluxConverter V134 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'heatfluxconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-heatfluxconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-heatfluxconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-heatfluxconvert.css')) : '134') }}">
<script type="module" src="{{ asset('assets/js/visuals/heatfluxconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/heatfluxconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/heatfluxconvert-visual.js')) : '134') }}"></script>
@endif
<!-- /RapidCalc HeatFluxConverter V134 -->
<!-- RapidCalc InductiveReactance V134 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'inductivereactance')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-inductivereactance.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-inductivereactance.css')) ? filemtime(public_path('assets/css/rapidcalc-inductivereactance.css')) : '134') }}">
<script type="module" src="{{ asset('assets/js/visuals/inductivereactance-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/inductivereactance-visual.js')) ? filemtime(public_path('assets/js/visuals/inductivereactance-visual.js')) : '134') }}"></script>
@endif
<!-- /RapidCalc InductiveReactance V134 -->
<!-- RapidCalc TileCost V134 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'tilecost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-tilecost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-tilecost.css')) ? filemtime(public_path('assets/css/rapidcalc-tilecost.css')) : '134') }}">
<script type="module" src="{{ asset('assets/js/visuals/tilecost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/tilecost-visual.js')) ? filemtime(public_path('assets/js/visuals/tilecost-visual.js')) : '134') }}"></script>
@endif
<!-- /RapidCalc TileCost V134 -->
<!-- RapidCalc DebtRatio V135 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'debtratio')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-debtratio.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-debtratio.css')) ? filemtime(public_path('assets/css/rapidcalc-debtratio.css')) : '135') }}">
<script type="module" src="{{ asset('assets/js/visuals/debtratio-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/debtratio-visual.js')) ? filemtime(public_path('assets/js/visuals/debtratio-visual.js')) : '135') }}"></script>
@endif
<!-- /RapidCalc DebtRatio V135 -->
<!-- RapidCalc PercentileRank V135 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'percentilerank')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-percentilerank.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-percentilerank.css')) ? filemtime(public_path('assets/css/rapidcalc-percentilerank.css')) : '135') }}">
<script type="module" src="{{ asset('assets/js/visuals/percentilerank-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/percentilerank-visual.js')) ? filemtime(public_path('assets/js/visuals/percentilerank-visual.js')) : '135') }}"></script>
@endif
<!-- /RapidCalc PercentileRank V135 -->
<!-- RapidCalc IlluminanceConverter V135 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'illuminanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-illuminanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-illuminanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-illuminanceconvert.css')) : '135') }}">
<script type="module" src="{{ asset('assets/js/visuals/illuminanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/illuminanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/illuminanceconvert-visual.js')) : '135') }}"></script>
@endif
<!-- /RapidCalc IlluminanceConverter V135 -->
<!-- RapidCalc LCResonance V135 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'lcresonance')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-lcresonance.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-lcresonance.css')) ? filemtime(public_path('assets/css/rapidcalc-lcresonance.css')) : '135') }}">
<script type="module" src="{{ asset('assets/js/visuals/lcresonance-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/lcresonance-visual.js')) ? filemtime(public_path('assets/js/visuals/lcresonance-visual.js')) : '135') }}"></script>
@endif
<!-- /RapidCalc LCResonance V135 -->
<!-- RapidCalc PavingCost V135 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pavingcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pavingcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pavingcost.css')) ? filemtime(public_path('assets/css/rapidcalc-pavingcost.css')) : '135') }}">
<script type="module" src="{{ asset('assets/js/visuals/pavingcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pavingcost-visual.js')) ? filemtime(public_path('assets/js/visuals/pavingcost-visual.js')) : '135') }}"></script>
@endif
<!-- /RapidCalc PavingCost V135 -->
<!-- RapidCalc PEGRatio V136 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pegratio')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pegratio.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pegratio.css')) ? filemtime(public_path('assets/css/rapidcalc-pegratio.css')) : '136') }}">
<script type="module" src="{{ asset('assets/js/visuals/pegratio-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pegratio-visual.js')) ? filemtime(public_path('assets/js/visuals/pegratio-visual.js')) : '136') }}"></script>
@endif
<!-- /RapidCalc PEGRatio V136 -->
<!-- RapidCalc InterquartileRange V136 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'iqr')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-iqr.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-iqr.css')) ? filemtime(public_path('assets/css/rapidcalc-iqr.css')) : '136') }}">
<script type="module" src="{{ asset('assets/js/visuals/iqr-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/iqr-visual.js')) ? filemtime(public_path('assets/js/visuals/iqr-visual.js')) : '136') }}"></script>
@endif
<!-- /RapidCalc InterquartileRange V136 -->
<!-- RapidCalc LuminanceConverter V136 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'luminanceconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-luminanceconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-luminanceconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-luminanceconvert.css')) : '136') }}">
<script type="module" src="{{ asset('assets/js/visuals/luminanceconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/luminanceconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/luminanceconvert-visual.js')) : '136') }}"></script>
@endif
<!-- /RapidCalc LuminanceConverter V136 -->
<!-- RapidCalc RCTimeConstant V136 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'rctimeconstant')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-rctimeconstant.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-rctimeconstant.css')) ? filemtime(public_path('assets/css/rapidcalc-rctimeconstant.css')) : '136') }}">
<script type="module" src="{{ asset('assets/js/visuals/rctimeconstant-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/rctimeconstant-visual.js')) ? filemtime(public_path('assets/js/visuals/rctimeconstant-visual.js')) : '136') }}"></script>
@endif
<!-- /RapidCalc RCTimeConstant V136 -->
<!-- RapidCalc InsulationCost V136 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'insulationcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-insulationcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-insulationcost.css')) ? filemtime(public_path('assets/css/rapidcalc-insulationcost.css')) : '136') }}">
<script type="module" src="{{ asset('assets/js/visuals/insulationcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/insulationcost-visual.js')) ? filemtime(public_path('assets/js/visuals/insulationcost-visual.js')) : '136') }}"></script>
@endif
<!-- /RapidCalc InsulationCost V136 -->
<!-- RapidCalc DebtToEquity V124 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'debttoequity')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-debttoequity.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-debttoequity.css')) ? filemtime(public_path('assets/css/rapidcalc-debttoequity.css')) : '124') }}">
<script type="module" src="{{ asset('assets/js/visuals/debttoequity-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/debttoequity-visual.js')) ? filemtime(public_path('assets/js/visuals/debttoequity-visual.js')) : '124') }}"></script>
@endif
<!-- /RapidCalc DebtToEquity V124 -->
<!-- RapidCalc MatrixAddition V124 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'matrixadd')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-matrixadd.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-matrixadd.css')) ? filemtime(public_path('assets/css/rapidcalc-matrixadd.css')) : '124') }}">
<script type="module" src="{{ asset('assets/js/visuals/matrixadd-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/matrixadd-visual.js')) ? filemtime(public_path('assets/js/visuals/matrixadd-visual.js')) : '124') }}"></script>
@endif
<!-- /RapidCalc MatrixAddition V124 -->
<!-- RapidCalc SpecificHeatConverter V124 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'specificheatconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-specificheatconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-specificheatconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-specificheatconvert.css')) : '124') }}">
<script type="module" src="{{ asset('assets/js/visuals/specificheatconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/specificheatconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/specificheatconvert-visual.js')) : '124') }}"></script>
@endif
<!-- /RapidCalc SpecificHeatConverter V124 -->
<!-- RapidCalc SpringPeriod V124 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'springperiod')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-springperiod.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-springperiod.css')) ? filemtime(public_path('assets/css/rapidcalc-springperiod.css')) : '124') }}">
<script type="module" src="{{ asset('assets/js/visuals/springperiod-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/springperiod-visual.js')) ? filemtime(public_path('assets/js/visuals/springperiod-visual.js')) : '124') }}"></script>
@endif
<!-- /RapidCalc SpringPeriod V124 -->
<!-- RapidCalc FlooringCost V124 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'flooringcost')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-flooringcost.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-flooringcost.css')) ? filemtime(public_path('assets/css/rapidcalc-flooringcost.css')) : '124') }}">
<script type="module" src="{{ asset('assets/js/visuals/flooringcost-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/flooringcost-visual.js')) ? filemtime(public_path('assets/js/visuals/flooringcost-visual.js')) : '124') }}"></script>
@endif
<!-- /RapidCalc FlooringCost V124 -->
<!-- RapidCalc DownPayment V125 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'downpayment')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-downpayment.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-downpayment.css')) ? filemtime(public_path('assets/css/rapidcalc-downpayment.css')) : '125') }}">
<script type="module" src="{{ asset('assets/js/visuals/downpayment-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/downpayment-visual.js')) ? filemtime(public_path('assets/js/visuals/downpayment-visual.js')) : '125') }}"></script>
@endif
<!-- /RapidCalc DownPayment V125 -->
<!-- RapidCalc VectorProjection V125 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'vectorprojection')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-vectorprojection.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-vectorprojection.css')) ? filemtime(public_path('assets/css/rapidcalc-vectorprojection.css')) : '125') }}">
<script type="module" src="{{ asset('assets/js/visuals/vectorprojection-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/vectorprojection-visual.js')) ? filemtime(public_path('assets/js/visuals/vectorprojection-visual.js')) : '125') }}"></script>
@endif
<!-- /RapidCalc VectorProjection V125 -->
<!-- RapidCalc MassFlowRateConverter V125 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'massflowconvert')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-massflowconvert.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-massflowconvert.css')) ? filemtime(public_path('assets/css/rapidcalc-massflowconvert.css')) : '125') }}">
<script type="module" src="{{ asset('assets/js/visuals/massflowconvert-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/massflowconvert-visual.js')) ? filemtime(public_path('assets/js/visuals/massflowconvert-visual.js')) : '125') }}"></script>
@endif
<!-- /RapidCalc MassFlowRateConverter V125 -->
<!-- RapidCalc FreeFall V125 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'freefall')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-freefall.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-freefall.css')) ? filemtime(public_path('assets/css/rapidcalc-freefall.css')) : '125') }}">
<script type="module" src="{{ asset('assets/js/visuals/freefall-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/freefall-visual.js')) ? filemtime(public_path('assets/js/visuals/freefall-visual.js')) : '125') }}"></script>
@endif
<!-- /RapidCalc FreeFall V125 -->
<!-- RapidCalc DeckBoard V125 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'deckboard')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-deckboard.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-deckboard.css')) ? filemtime(public_path('assets/css/rapidcalc-deckboard.css')) : '125') }}">
<script type="module" src="{{ asset('assets/js/visuals/deckboard-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/deckboard-visual.js')) ? filemtime(public_path('assets/js/visuals/deckboard-visual.js')) : '125') }}"></script>
@endif
<!-- /RapidCalc DeckBoard V125 -->
{{-- CalculatorGrove color theme V142 --}}
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-theme-v142.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-theme-v142.css')) }}">
{{-- CalculatorGrove Five Calculators V144 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['payablesturnover','geometricseq','pressureconvert','capacitorcharge','pipevolume'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-five-v144.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-five-v144.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-five-v144.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-five-v144.js')) }}"></script>
@endif
{{-- /CalculatorGrove Five Calculators V144 --}}
{{-- CalculatorGrove Five Calculators V145 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['cashconversioncycle','binomialprobability','massconcentrationconvert','coulomblaw','rainwatercollection'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-five-v145.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-five-v145.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-five-v145.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-five-v145.js')) }}"></script>
@endif
{{-- /CalculatorGrove Five Calculators V145 --}}
{{-- CalculatorGrove Five Calculators V146 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['interestcoverageratio','poissonprobability','momentofinertiaconvert','newtongravitation','plastervolume'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-five-v146.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-five-v146.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-five-v146.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-five-v146.js')) }}"></script>
@endif
{{-- /CalculatorGrove Five Calculators V146 --}}
{{-- CalculatorGrove Five Calculators V147 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['dayssalesoutstanding','bayestheorem','molarconcentrationconvert','rotationalkineticenergy','sandvolume'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-five-v147.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-five-v147.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-five-v147.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-five-v147.js')) }}"></script>
@endif
{{-- /CalculatorGrove Five Calculators V147 --}}
{{-- CalculatorGrove Bulk Factory V148 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['overtimepay','ptoaccrual','salescommission','evchargingcost','cardepreciation','cdinterest','dimensionalweight','rentalyield','carleasepayment','costperhire'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-bulk-v148.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-bulk-v148.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-bulk-v148.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-bulk-v148.js')) }}"></script>
@endif
{{-- /CalculatorGrove Bulk Factory V148 --}}
{{-- CalculatorGrove Bulk Factory V149 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['rentaffordability','homeequity','mortgagepointsbreakeven','mortgageescrow','interestonlypayment','loanoriginationfee','creditutilization','creditcardinterest','rentincrease','grossrentmultiplier','roas','cpm','cpc','ctr','costperlead','customeracquisitioncost','averageordervalue','conversionrate','customerlifetimevalue','customerschurn','employeeturnover','billableutilization','laborcost','reorderpoint','paymentprocessingfee','breakevenroas','wallstudcount','drywallscrew','jointcompound','baseboard','roofshingles','roofunderlayment','deckjoistcount','retainingwallblocks','poolfilltime','pipeflow','sprinklerwateruse','insulationrvalue','curtainfabric','evchargingtime','evcostpermile','fuelcostpermile','annualmileage','vehicleownershipcost','fuelsavings','attendancepercentage','typingspeed','recipescaling','bakingpanconversion','photoprintsize'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-bulk-v149.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-bulk-v149.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-bulk-v149.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-bulk-v149.js')) }}"></script>
@endif
{{-- /CalculatorGrove Bulk Factory V149 --}}
{{-- CalculatorGrove Bulk Factory V150 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['refinancebreakeven','mortgageclosingcost','propertytax','proratedrent','monthlybudget','realreturn','investmentfeeimpact','averagestockprice','stockprofit','dividendincome','pricetosales','effectiveannualrate','simplecompoundcomparison','loanpaymentbreakdown','debtpayoffprogress','cashrunway','monthlycashflow','ebitdamargin','revenueperemployee','salesgrowth','profitperorder','adsenserevenue','pagerpm','cartabandonment','inventoryfillrate','inventorydays','safetystock','freelancehourlyrate','projectcostestimate','pricepersquarefoot','graveldrivewaycost','drivewaysealcoat','gutterlength','deckstain','cabinethardware','siding','plywoodsheet','landscapefabric','palletlayers','staircarpet','laundrycost','showerwaterusage','solarpayback','solaroutput','batteryruntime','powerbankcharge','internetdatausage','videofilesize','finalgradeneeded','fueltankrange'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-bulk-v150.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-bulk-v150.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-bulk-v150.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-bulk-v150.js')) }}"></script>
@endif
{{-- /CalculatorGrove Bulk Factory V150 --}}
{{-- CalculatorGrove Bulk Factory V151 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['monthlyrecurringrevenue','netrevenueretention','cacpayback','arpu','weightedpipeline','salesquota','landedcost','sellthrough','inventoryshrinkage','eoq','stockcoverage','productreturnrate','manufacturingyield','absenteeismrate','emailengagement','podcastadrevenue','affiliateearnings','socialengagement','advertisingfrequency','moveincost','rentpersquarefoot','discounttax','materialwastecost','tieredelectricitybill','heatpumpcost','applianceenergycomparison','waterbill','roadtripcost','commutecost','travelbudget','luggageallowance','parkingcost','mobileplancost','pixeldensity','imageresize','audiofilesize','timelapsemovie','printfilamentcost','paperweight','rolllength','pondliner','grassseed','lawnmowingtime','roofsurfacearea','trenchbackfill','poolturnovertime','aquariumwaterchange','cartonpacking','airchanges','waterheatingenergy'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-bulk-v151.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-bulk-v151.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-bulk-v151.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-bulk-v151.js')) }}"></script>
@endif
{{-- /CalculatorGrove Bulk Factory V151 --}}
{{-- CalculatorGrove Bulk Factory V152 --}}
@if(isset($calculator) && in_array($calculator['engine'] ?? '', ['rentalcashflow','capratevalue','houseflipprofit','cartradeinequity','vehicleleasebuy','stocksplit','taxequivalentyield','mortgageoffset','tradecreditdiscount','rentsplitroomsize','restaurantfoodcost','hotelrevpar','restauranttables','subscriptionproration','receivableaging','oee','takt','defectppm','aitokencost','cloudstoragecost','websitebandwidth','videowatchtime','rawimagesize','backupstorage','gpa','surveysamplesize','abtestuplift','surveyresponse','scaledrawing','tiresize','wheeloffset','enginedisplacement','vehiclerpm','fencepickets','postholeconcrete','boardbatten','baseballera','baseballwhip','basketballts','cricketrequiredrr'], true))
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-bulk-v152.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-bulk-v152.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/calculatorgrove-bulk-v152.js') }}?v={{ filemtime(public_path('assets/js/visuals/calculatorgrove-bulk-v152.js')) }}"></script>
@endif
{{-- /CalculatorGrove Bulk Factory V152 --}}
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-footer-v164.css') }}?v=164">
</head>
<body>
  <header class="site-header">
    <div class="shell header-inner">
      <a href="{{ route('rapidcalc.home') }}" class="brand" aria-label="CalculatorGrove homepage">
        <img src="{{ asset('assets/brand/calculatorgrove-logo.svg') }}" alt="CalculatorGrove" width="235" height="40" loading="eager" decoding="async">
      </a>
      <nav aria-label="Main navigation" class="navigation">
        <a href="{{ route('rapidcalc.home') }}">Home</a>
        <a href="{{ route('rapidcalc.home') }}#calculators">All calculators</a>
        <a href="{{ route('rapidcalc.guides.index') }}">Guides</a>
        <a href="{{ route('calculatorgrove.blog.index') }}">Blog</a>
      </nav>
      <!-- RapidCalc preferences controls V14 -->
      @include('layouts.rapidcalc-preferences')
      <!-- /RapidCalc preferences controls V14 -->
    </div>
  </header>
{{-- RapidCalc global demo ads V189 --}}
@include('components.rapidcalc-demo-ad189', ['placement'=>'top'])
  <main>@yield('content')</main>
@include('components.rapidcalc-demo-ad189', ['placement'=>'bottom'])
  @include('components.calculatorgrove-footer')
@include('layouts.rapidcalc-category-menu')
{{-- V177 scope: assets/js/rapidcalc-compact-directory.js --}}
@if($rcAssetHome177)
<script src="{{ asset('assets/js/rapidcalc-compact-directory.js') }}?v=170" defer></script>
@endif
{{-- V177 scope: assets/js/rapidcalc-quick-finder.js --}}
@if($rcAssetHome177)
<script src="{{ asset('assets/js/rapidcalc-quick-finder.js') }}?v=173" defer></script>
@endif
{{-- CalculatorGrove intent navigation V167: guest/public only, opt-in --}}
@if(config('calculatorgrove_navigation.intent_prefetch') && config('rapidcalc_admin.indexable') && empty($forceNoindex) && !request()->is('admin', 'admin/*') && auth()->guest())
<script defer src="{{ asset('assets/js/calculatorgrove-intent-v167.js') }}?v=167"></script>
@endif
</body>
</html>
