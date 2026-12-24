@extends('layouts.rapidcalc')
<?php
$seoTitle=$guide->seo_title;$seoDescription=$guide->seo_description;
$articleSchema=['@'.'context'=>'https://schema.org','@type'=>'Article','headline'=>$guide->title,'description'=>$guide->excerpt,'mainEntityOfPage'=>$guide->publicUrl(),'dateModified'=>$guide->updated_at->toAtomString()];
if($guide->published_at)$articleSchema['datePublished']=$guide->published_at->toAtomString();
$authorMeta=\App\Support\CalculatorGroveAuthors::metadata($guide);
$articleSchema['author']=$authorMeta;
$articleSchema['publisher']=['@type'=>'Organization','name'=>'CalculatorGrove','url'=>route('rapidcalc.home')];
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
<script type="application/ld+json">{!! json_encode($articleSchema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-editorial-v157.css') }}?v=157">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-authors-v159.css') }}?v=159">
@endpush
@section('content')
@php
$minutes=\App\Support\CalculatorGroveEditorial::minutes($guide->excerpt.' '.implode(' ',array_column($guide->sections,'body')));
$entries=[];
foreach($guide->sections as $i=>$section)$entries[]=['id'=>'article-section-'.$i,'heading'=>$section['heading']];
if($guide->sources)$entries[]=['id'=>'article-sources','heading'=>'Sources & further reading'];
@endphp
<article class="shell cg-editorial" id="article-top">
 <nav class="cg-editorial-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('rapidcalc.guides.index') }}">Guides</a><span aria-hidden="true">/</span><span aria-current="page">{{ $guide->title }}</span></nav>
 <header class="cg-editorial-hero">
  <p class="cg-article-label">Calculator guide @unless($guide->published)<span class="cg-draft-label">Draft preview</span>@endunless</p>
  <h1>{{ $guide->title }}</h1><p class="cg-editorial-lede">{{ $guide->excerpt }}</p>
  @include('components.cg-article-byline',['article'=>$guide,'authorMeta'=>$authorMeta,'readingMinutes'=>$minutes])
 </header>
 <div class="cg-editorial-layout">
  <aside class="cg-editorial-sidebar">@include('components.cg-editorial-toc',['entries'=>$entries]) @include('components.cg-editorial-tool',['compact'=>true])</aside>
  <div class="cg-editorial-content">
   <details class="cg-editorial-mobile-toc"><summary>Contents <span>{{ count($entries) }} sections</span></summary>@include('components.cg-editorial-toc',['entries'=>$entries])</details>
   @foreach($guide->sections as $section)
    @php $kind=\App\Support\CalculatorGroveEditorial::kind($section['heading']); @endphp
    <section id="article-section-{{ $loop->index }}" class="cg-editorial-section cg-section-{{ $kind }}">
     <h2>{{ $section['heading'] }}</h2>
     @include('guides.blocks',['sectionBody'=>$section['body'],'sectionKind'=>$kind])
    </section>
    @if($loop->index===1 && count($guide->sections)>=4) @include('components.rapidcalc-ad',['placement'=>'guide_content']) @endif
   @endforeach
   @if($guide->sources)<section class="cg-editorial-section cg-section-sources" id="article-sources"><h2>Sources &amp; further reading</h2><ul>@foreach($guide->sources as $source)<li><a href="{{ $source }}" target="_blank" rel="noopener noreferrer">{{ $source }}</a></li>@endforeach</ul></section>@endif
   @include('components.cg-editorial-tool',['compact'=>false])
   <nav class="cg-editorial-bottom" aria-label="Article navigation"><a href="{{ route('rapidcalc.guides.index') }}">← All guides</a><a href="#article-top">Back to top ↑</a></nav>
  </div>
 </div>
</article>
@endsection
