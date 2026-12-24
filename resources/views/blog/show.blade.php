@extends('layouts.rapidcalc')
@php
$seoTitle=$post->seo_title;$seoDescription=$post->seo_description;
$schema=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post->title,'description'=>$post->excerpt,'mainEntityOfPage'=>$post->publicUrl(),'dateModified'=>$post->updated_at->toAtomString()];
if($post->published_at)$schema['datePublished']=$post->published_at->toAtomString();
if($post->author_name)$schema['author']=['@type'=>'Person','name'=>$post->author_name];
$breadcrumbs=['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
 ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('rapidcalc.home')],
 ['@type'=>'ListItem','position'=>2,'name'=>'Blog','item'=>url('/blog/')],
 ['@type'=>'ListItem','position'=>3,'name'=>$post->title,'item'=>$post->publicUrl()]]];
@endphp
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-blog-v154.css') }}?v=154">
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbs,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<article class="shell guide-article cg-blog"><p class="breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / <a href="{{ route('calculatorgrove.blog.index') }}">Blog</a> / {{ $post->title }}</p>
<header class="guide-article-head"><h1>{{ $post->title }}</h1><p>{{ $post->excerpt }}</p><div class="guide-meta">@if($post->author_name)<span>By {{ $post->author_name }}</span>@endif<span>Updated {{ $post->updated_at->format('j M Y') }}</span></div></header>
<div class="cg-blog-body">{!! \Illuminate\Support\Str::markdown($post->body,['html_input'=>'strip','allow_unsafe_links'=>false,'max_nesting_level'=>20]) !!}</div>
@if($relatedCalculator)<aside class="guide-tool-link"><div><h2>{{ $relatedCalculator->title }}</h2><p>{{ $relatedCalculator->description }}</p></div><a class="primary-button" href="{{ \App\Support\RapidCalcUrl::page($relatedCalculator) }}">Open calculator →</a></aside>@endif
<p><a href="{{ route('calculatorgrove.blog.index') }}">← All articles</a></p></article>
@endsection
