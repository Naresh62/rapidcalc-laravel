@extends('layouts.rapidcalc')
<?php
$seoTitle='RapidCalc – Free Online Calculators with Clear Explanations';
$seoDescription='Find free calculators for math and everyday tasks. Get quick results, clear formulas, worked examples and practical guides with RapidCalc.';
$categoryLabels=['math'=>'Math','finance'=>'Finance','health'=>'Health','utility'=>'Everyday'];
$categoryFor=fn($page)=>in_array($page['engine'],['ratio','percentage','grade','slope','volume'],true)?'math':$page['category'];
$categories=$calculators->map($categoryFor)->unique()->sort()->values();
$featured=$calculators->get('ratio-calculator') ?? $calculators->first();
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-home.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-home.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-home.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-home.js')) }}"></script>
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'RapidCalc','url'=>route('rapidcalc.home'),'description'=>$seoDescription],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-home-calculator.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-home-calculator.css')) }}">
<script type="module" src="{{ asset('assets/js/home-calculator/ui.js') }}?v={{ filemtime(public_path('assets/js/home-calculator/ui.js')) }}"></script>
@endpush
@section('content')
<div class="home-page">
<section class="home-hero"><div class="shell home-hero-inner home-live-hero"><div class="home-live-intro"><span class="home-kicker">FREE TO USE · NO ACCOUNT NEEDED</span><h1>Everyday numbers. <span>Simply solved.</span></h1><p>Calculate right here, or choose a dedicated tool for your next question.</p></div>
@include('home.calculator')
</div></section>
<section class="shell home-directory" id="calculators"><div class="home-section-head"><div><span class="home-kicker">THE TOOLKIT</span><h2>A useful tool for your next question.</h2><p>Choose a calculator. Enter your numbers. See the method.</p></div><span class="home-total">{{ $calculators->count() }} {{ $calculators->count()===1 ? 'calculator' : 'calculators' }} available</span></div>
<div class="home-search-row"><div class="home-search"><span aria-hidden="true">⌕</span><label for="home-search" class="home-sr-only">Search published calculators by name or topic</label><input id="home-search" type="search" placeholder="Search calculators…" autocomplete="off" maxlength="200"></div><div class="home-filters" role="group" aria-label="Filter calculators by category"><button type="button" class="active" data-home-category="all" aria-pressed="true">All tools</button>@foreach($categories as $category)<button type="button" data-home-category="{{ $category }}" aria-pressed="false">{{ $categoryLabels[$category] ?? ucfirst($category) }}</button>@endforeach</div></div>
<p class="home-search-status" id="home-search-status" role="status" aria-live="polite">Showing {{ $calculators->count() }} calculators</p>
<div class="home-tool-grid">
@foreach($calculators as $calculator)
<?php $category=$categoryFor($calculator);$categoryLabel=$categoryLabels[$category] ?? ucfirst($category); ?>
<article class="home-tool-card" data-home-tool data-category="{{ $category }}" data-search="{{ strtolower($calculator['title'].' '.$calculator['description'].' '.$categoryLabel.' '.$calculator['engine']) }}"><div class="home-card-top"><span class="home-tool-symbol" aria-hidden="true">{{ ['ratio'=>'÷','percentage'=>'%','time'=>'◷','grade'=>'A','slope'=>'↗','volume'=>'▱','speed-distance-time'=>'→'][$calculator['engine']] ?? 'ƒ' }}</span><span class="home-category-label">{{ $categoryLabel }}</span></div><h3><a href="{{ \App\Support\RapidCalcUrl::page($calculator) }}">{{ $calculator['title'] }}</a></h3><p>{{ $calculator['description'] }}</p><a class="home-card-link" href="{{ \App\Support\RapidCalcUrl::page($calculator) }}" aria-label="Open {{ $calculator['title'] }}">Open calculator <span aria-hidden="true">↗</span></a></article>
@endforeach
</div>
<div class="home-empty" id="home-empty" @if($calculators->isNotEmpty()) hidden @endif><h3>{{ $calculators->isEmpty() ? 'More tools are on the way.' : 'No matching calculators.' }}</h3><p>{{ $calculators->isEmpty() ? 'Explore the learning hub for practical explanations.' : 'Try another keyword or choose a different category.' }}</p>@if($calculators->isNotEmpty())<button type="button" id="home-clear" class="home-clear">Clear search and filters</button>@else<a href="{{ route('rapidcalc.guides.index') }}">Browse guides →</a>@endif</div>
</section>
<section class="home-how"><div class="shell"><div class="home-section-head"><div><span class="home-kicker">ANSWERS WITH CONTEXT</span><h2>More than a number on a screen.</h2></div></div><div class="home-how-grid"><article><span>01</span><h3>Start with your question</h3><p>Choose a tool for the task, from simplifying ratios to planning durations.</p></article><article><span>02</span><h3>Make the inputs clear</h3><p>Check the labels, select your units and enter the values you know.</p></article><article><span>03</span><h3>Understand the result</h3><p>Read the formula, examples and limitations alongside your answer.</p></article></div></div></section>
<section class="shell home-guides"><div class="home-section-head"><div><span class="home-kicker">THE LEARNING HUB</span><h2>A little explanation. A lot more confidence.</h2><p>Practical guides to help you use the tools and understand the maths.</p></div><a class="home-secondary" href="{{ route('rapidcalc.guides.index') }}">View all guides →</a></div>
<div class="home-guide-grid">@forelse($homeGuides as $guide)<article class="home-guide-card"><span class="home-category-label">PRACTICAL GUIDE</span><h3><a href="{{ $guide->publicUrl() }}">{{ $guide->title }}</a></h3><p>{{ $guide->excerpt }}</p><a class="home-card-link" href="{{ $guide->publicUrl() }}" aria-label="Read {{ $guide->title }}">Read guide <span aria-hidden="true">→</span></a></article>@empty<div class="home-guide-empty"><h3>Clear explanations, built around real questions.</h3><p>New guides will appear here as they are published.</p><a class="home-secondary" href="#calculators">Explore the calculators →</a></div>@endforelse</div>
</section>
</div>
@endsection
