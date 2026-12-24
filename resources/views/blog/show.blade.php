@extends('layouts.rapidcalc')
@php
$seoTitle=$post->seo_title;$seoDescription=$post->seo_description;
$editorial=\App\Support\CalculatorGroveEditorial::blog($post->body);
$entries=array_values(array_filter($editorial['sections'],fn($section)=>$section['heading']!==''));
$schema=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$post->title,'description'=>$post->excerpt,'mainEntityOfPage'=>$post->publicUrl(),'dateModified'=>$post->updated_at->toAtomString()];
if($post->published_at)$schema['datePublished']=$post->published_at->toAtomString();
$authorMeta=\App\Support\CalculatorGroveAuthors::metadata($post);
$schema['author']=$authorMeta;
$schema['publisher']=['@type'=>'Organization','name'=>'CalculatorGrove','url'=>route('rapidcalc.home')];
$breadcrumbs=['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
 ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('rapidcalc.home')],
 ['@type'=>'ListItem','position'=>2,'name'=>'Blog','item'=>url('/blog/')],
 ['@type'=>'ListItem','position'=>3,'name'=>$post->title,'item'=>$post->publicUrl()]]];
@endphp
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-editorial-v157.css') }}?v=157">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-authors-v159.css') }}?v=159">
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbs,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<article class="shell cg-editorial" id="article-top">
 <nav class="cg-editorial-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a><span aria-hidden="true">/</span><a href="{{ route('calculatorgrove.blog.index') }}">Blog</a><span aria-hidden="true">/</span><span aria-current="page">{{ $post->title }}</span></nav>
 <header class="cg-editorial-hero">
  <p class="cg-article-label">Blog article @unless($post->published)<span class="cg-draft-label">Draft preview</span>@endunless</p>
  <h1>{{ $post->title }}</h1>
  <p class="cg-editorial-lede">{{ $post->excerpt }}</p>
  @include('components.cg-article-byline',['article'=>$post,'authorMeta'=>$authorMeta,'readingMinutes'=>$editorial['minutes']])
 </header>
 <div class="cg-editorial-layout">
  <aside class="cg-editorial-sidebar">
   @include('components.cg-editorial-toc',['entries'=>$entries])
   @include('components.cg-editorial-tool',['compact'=>true])
  </aside>
  <div class="cg-editorial-content">
   @if(count($entries)>0)<details class="cg-editorial-mobile-toc"><summary>Contents <span>{{ count($entries) }} sections</span></summary>@include('components.cg-editorial-toc',['entries'=>$entries])</details>@endif
   @foreach($editorial['sections'] as $section)
   <section class="cg-editorial-section cg-section-{{ $section['kind'] }}" id="{{ $section['id'] }}">
    @if($section['heading']!=='')<h2>{{ $section['heading'] }}</h2>@endif
    {!! $section['html'] !!}
   </section>
   @if($loop->index===1 && count($editorial['sections'])>=4) @include('components.rapidcalc-ad',['placement'=>'blog_content']) @endif
   @endforeach
   @include('components.cg-editorial-tool',['compact'=>false])
   <nav class="cg-editorial-bottom" aria-label="Article navigation"><a href="{{ route('calculatorgrove.blog.index') }}">← All articles</a><a href="#article-top">Back to top ↑</a></nav>
  </div>
 </div>
</article>
@endsection
