@extends('layouts.rapidcalc')
<?php $seoTitle='Calculator Guides & Tutorials | CalculatorGrove';$seoDescription='Practical explanations, formulas and worked examples to help you use RapidCalc calculators.'; ?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
@endpush
@section('content')
<section class="shell guides-directory"><p class="breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / Guides</p><div class="guides-intro"><span class="eyebrow">CALCULATORGROVE LEARNING HUB</span><h1>Understand the numbers.</h1><p>Practical guides, clear methods and real examples.</p></div>
<div class="guides-grid">
@forelse($guides as $guide)
<article class="guide-card"><span class="guide-kicker">CALCULATOR GUIDE</span><h2><a href="{{ $guide->publicUrl() }}">{{ $guide->title }}</a></h2><p>{{ $guide->excerpt }}</p><a class="guide-open" href="{{ $guide->publicUrl() }}">Read guide →</a></article>
@empty<p class="guides-empty">No guides have been published here yet. <a href="{{ route('rapidcalc.home') }}#calculators">Explore the calculators</a>.</p>@endforelse
</div>
<nav class="guide-pagination" aria-label="Guide pages">@if($guides->previousPageUrl())<a href="{{ $guides->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $guides->currentPage() }} of {{ $guides->lastPage() }}</span>@if($guides->nextPageUrl())<a href="{{ $guides->nextPageUrl() }}">Next →</a>@endif</nav>
</section>
@endsection
