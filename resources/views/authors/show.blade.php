@extends('layouts.rapidcalc')
@php
 $seoTitle=$name.' | CalculatorGrove Author';
 $seoDescription=$bio ? \Illuminate\Support\Str::limit(strip_tags($bio),155) : 'Published articles and calculator guides by '.$name.'.';
@endphp
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-editorial-v157.css') }}?v=157">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-authors-v159.css') }}?v=159">
@endpush
@section('content')
<section class="shell cg-editorial cg-author-profile">
 <nav class="cg-editorial-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a><span>/</span><span aria-current="page">{{ $name }}</span></nav>
 <header class="cg-editorial-hero cg-author-profile-hero">
  <span class="cg-author-avatar cg-author-profile-avatar" aria-hidden="true">{{ $brand?'G':\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($name,0,1)) }}</span>
  <div>
   <h1>{{ $name }}</h1>
   @if($bio)<p class="cg-editorial-lede">{{ $bio }}</p>@endif
   <p class="cg-author-profile-count">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('article',$posts->total()) }} · {{ $guides->total() }} {{ \Illuminate\Support\Str::plural('guide',$guides->total()) }}</p>
  </div>
 </header>
 @if($posts->total()>0)
 <section class="cg-author-works"><h2>Blog articles</h2><div class="guides-grid">
 @foreach($posts as $post)<article class="guide-card"><h3><a href="{{ $post->publicUrl() }}">{{ $post->title }}</a></h3><p>{{ $post->excerpt }}</p><a class="guide-open" href="{{ $post->publicUrl() }}">Read article →</a></article>@endforeach
 </div><nav class="guide-pagination" aria-label="Author article pages">@if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>@if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Next →</a>@endif</nav></section>
 @endif
 @if($guides->total()>0)
 <section class="cg-author-works"><h2>Calculator guides</h2><div class="guides-grid">
 @foreach($guides as $guide)<article class="guide-card"><h3><a href="{{ $guide->publicUrl() }}">{{ $guide->title }}</a></h3><p>{{ $guide->excerpt }}</p><a class="guide-open" href="{{ $guide->publicUrl() }}">Read guide →</a></article>@endforeach
 </div><nav class="guide-pagination" aria-label="Author guide pages">@if($guides->previousPageUrl())<a href="{{ $guides->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $guides->currentPage() }} of {{ $guides->lastPage() }}</span>@if($guides->nextPageUrl())<a href="{{ $guides->nextPageUrl() }}">Next →</a>@endif</nav></section>
 @endif
 @if($posts->total()===0 && $guides->total()===0)<p>No articles have been published under this author yet.</p>@endif
</section>
@endsection
