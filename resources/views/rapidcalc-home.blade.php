@extends('layouts.rapidcalc')
<?php
$seoTitle='Free Online Calculators & Converters | CalculatorGrove';
$seoDescription='Explore 500 free online calculators and converters for math, finance, health, science and everyday life. Get instant results, formulas and step-by-step examples.';
$categoryLabels=array_map(fn($info)=>$info['label'],\App\Support\RapidCalcSilos::CATEGORIES); // RapidCalc eight category directory V64
$categoryFor=fn($page)=>\App\Support\RapidCalcSilos::category($page);
$categories=$calculators->map($categoryFor)->unique()->sort()->values();
$featured=$calculators->get('ratio-calculator') ?? $calculators->first();
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-home.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-home.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-home.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-home.js')) }}"></script>
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'WebSite','name'=>'CalculatorGrove','url'=>route('rapidcalc.home'),'description'=>$seoDescription],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-home-calculator.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-home-calculator.css')) }}">
<script type="module" src="{{ asset('assets/js/home-calculator/ui.js') }}?v={{ filemtime(public_path('assets/js/home-calculator/ui.js')) }}"></script>
@endpush
@section('content')
<div class="home-page">
<div class="shell cg-home-top-ad">
@include('components.rapidcalc-ad',['placement'=>'home_top'])
</div>
<section class="home-hero"><div class="shell home-hero-inner home-live-hero"><div class="home-live-intro"><span class="home-kicker">FREE TO USE · NO ACCOUNT NEEDED</span><h1>Everyday numbers. <span>Simply solved.</span></h1><p>Calculate right here, or choose a dedicated tool for your next question.</p></div>
@include('home.calculator')
@include('components.rapidcalc-ad',['placement'=>'home_after'])
</div></section>
@include('components.rapidcalc-hubs')
@include('components.rapidcalc-compact-directory')
<section class="home-how"><div class="shell"><div class="home-section-head"><div><span class="home-kicker">ANSWERS WITH CONTEXT</span><h2>More than a number on a screen.</h2></div></div><div class="home-how-grid"><article><span>01</span><h3>Start with your question</h3><p>Choose a tool for the task, from simplifying ratios to planning durations.</p></article><article><span>02</span><h3>Make the inputs clear</h3><p>Check the labels, select your units and enter the values you know.</p></article><article><span>03</span><h3>Understand the result</h3><p>Read the formula, examples and limitations alongside your answer.</p></article></div></div></section>
<section class="shell home-guides"><div class="home-section-head"><div><span class="home-kicker">THE LEARNING HUB</span><h2>A little explanation. A lot more confidence.</h2><p>Practical guides to help you use the tools and understand the maths.</p></div><a class="home-secondary" href="{{ route('rapidcalc.guides.index') }}">View all guides →</a></div>
<div class="home-guide-grid">@forelse($homeGuides as $guide)<article class="home-guide-card"><span class="home-category-label">PRACTICAL GUIDE</span><h3><a href="{{ $guide->publicUrl() }}">{{ $guide->title }}</a></h3><p>{{ $guide->excerpt }}</p><a class="home-card-link" href="{{ $guide->publicUrl() }}" aria-label="Read {{ $guide->title }}">Read guide <span aria-hidden="true">→</span></a></article>@empty<div class="home-guide-empty"><h3>Clear explanations, built around real questions.</h3><p>New guides will appear here as they are published.</p><a class="home-secondary" href="#calculators">Explore the calculators →</a></div>@endforelse</div>
</section>
</div>
@endsection
