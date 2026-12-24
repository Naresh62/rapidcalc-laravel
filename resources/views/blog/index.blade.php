@extends('layouts.rapidcalc')
@php $seoTitle='CalculatorGrove Blog | Practical Calculator Guides & Articles';$seoDescription='Original articles about everyday math, money, measurement and practical calculations.'; @endphp
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
@endpush
@section('content')
<section class="shell guides-directory"><p class="breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / Blog</p><div class="guides-intro"><h1>CalculatorGrove Blog</h1><p>Practical articles, useful ideas and clear explanations.</p></div><div class="guides-grid">@forelse($posts as $post)<article class="guide-card"><h2><a href="{{ $post->publicUrl() }}">{{ $post->title }}</a></h2><p>{{ $post->excerpt }}</p><a class="guide-open" href="{{ $post->publicUrl() }}">Read article →</a></article>@empty<p class="guides-empty">No articles have been published yet. <a href="{{ route('rapidcalc.home') }}">Explore the calculators.</a></p>@endforelse</div>
<nav class="guide-pagination" aria-label="Blog pages">@if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>@if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Next →</a>@endif</nav></section>
@endsection
