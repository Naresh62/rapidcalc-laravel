@extends('layouts.rapidcalc')
<?php
$seoTitle=$guide->seo_title;$seoDescription=$guide->seo_description;
$articleSchema=['@'.'context'=>'https://schema.org','@type'=>'Article','headline'=>$guide->title,'description'=>$guide->excerpt,'mainEntityOfPage'=>$guide->publicUrl(),'dateModified'=>$guide->updated_at->toAtomString()];
if($guide->published_at)$articleSchema['datePublished']=$guide->published_at->toAtomString();
if($guide->author_name)$articleSchema['author']=['@type'=>'Person','name'=>$guide->author_name];
?>
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-guides.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-guides.css')) }}">
<script type="application/ld+json">{!! json_encode($articleSchema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')

<?php
$guideWords=str_word_count($guide->excerpt.' '.implode(' ',array_column($guide->sections,'body')));
$readingMinutes=max(1,(int)ceil($guideWords/200));
?>
<article class="shell guide-article" id="article-top">
 <p class="breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a><span aria-hidden="true"> / </span><a href="{{ route('rapidcalc.guides.index') }}">Guides</a><span aria-hidden="true"> / </span>{{ $guide->title }}</p>
 <header class="guide-article-head">
  <div class="guide-heading-top"><span class="eyebrow">RAPIDCALC LEARNING HUB</span><span class="guide-category">PRACTICAL GUIDE</span></div>
  <h1>{{ $guide->title }}</h1><p>{{ $guide->excerpt }}</p>
  <div class="guide-meta">@if($guide->author_name)<span>By {{ $guide->author_name }}</span>@endif<span>Updated {{ $guide->updated_at->format('j M Y') }}</span><span>About {{ $readingMinutes }} min read</span></div>
 </header>
 <div class="guide-body-layout">
  <aside class="guide-aside">
   <nav class="guide-toc" aria-label="Article sections"><strong>IN THIS GUIDE</strong>@foreach($guide->sections as $section)<a href="#article-section-{{ $loop->index }}"><span>{{ str_pad((string)$loop->iteration,2,'0',STR_PAD_LEFT) }}</span>{{ $section['heading'] }}</a>@endforeach</nav>
   @if($relatedCalculator)<div class="guide-sidebar-tool"><span class="guide-kicker">PUT IT INTO PRACTICE</span><h2>{{ $relatedCalculator->title }}</h2><p>Check the numbers with the related calculator.</p><a href="{{ \App\Support\RapidCalcUrl::page($relatedCalculator) }}">Open calculator <span aria-hidden="true">↗</span></a></div>@endif
  </aside>
  <div class="guide-body">
   <details class="guide-mobile-toc"><summary>In this guide <span>{{ count($guide->sections) }} sections</span></summary><nav aria-label="Article sections on mobile">@foreach($guide->sections as $section)<a href="#article-section-{{ $loop->index }}">{{ $section['heading'] }}</a>@endforeach</nav></details>
   @foreach($guide->sections as $section)
    <?php
    $heading=strtolower(trim($section['heading']));
    $kind=str_starts_with($heading,'example')?'example':(str_contains($heading,'quick answers')||str_contains($heading,'frequently asked')||in_array($heading,['faq','faqs'],true)?'faq':'text');
    ?>
    <section id="article-section-{{ $loop->index }}" class="article-section article-section-{{ $kind }}">
     @if($kind==='example')<span class="example-label">WORKED EXAMPLE</span>@endif
     <h2>{{ $section['heading'] }}</h2>
     @include('guides.blocks',['sectionBody'=>$section['body'],'sectionKind'=>$kind])
    </section>
    @if($loop->index===1 && count($guide->sections)>=4) @include('components.rapidcalc-ad',['placement'=>'guide_content']) @endif
   @endforeach
   @if($guide->sources)<section class="article-sources"><h2>Sources & further reading</h2><ul>@foreach($guide->sources as $source)<li><a href="{{ $source }}" target="_blank" rel="noopener noreferrer">{{ $source }} <span aria-hidden="true">↗</span></a></li>@endforeach</ul></section>@endif
   @if($relatedCalculator)<aside class="guide-tool-link"><div><span class="guide-kicker">READY TO TRY IT?</span><h2>{{ $relatedCalculator->title }}</h2><p>{{ $relatedCalculator->description }}</p></div><a class="primary-button" href="{{ \App\Support\RapidCalcUrl::page($relatedCalculator) }}">Open calculator →</a></aside>@endif
   <div class="guide-bottom-nav"><a href="{{ route('rapidcalc.guides.index') }}">← Explore all guides</a><a href="#article-top" data-top-link>Back to top ↑</a></div>
  </div>
 </div>
</article>
@endsection
