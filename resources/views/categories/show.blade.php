@extends('layouts.rapidcalc')
@php
$seoTitle=$group['label'].' Calculators — Free Tools & Worked Steps | RapidCalc';
$seoDescription=$group['description'];
$rcList=[];foreach($group['items'] as $page)$rcList[]=['@type'=>'ListItem','position'=>count($rcList)+1,'name'=>$page->title,'url'=>\App\Support\RapidCalcUrl::page($page)];
$rcCategoryBreadcrumb=[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('rapidcalc.home')],['@type'=>'ListItem','position'=>2,'name'=>$group['label'],'item'=>$canonicalUrl]];
if(isset($topicKey)){ $rcCategoryBreadcrumb[1]=['@type'=>'ListItem','position'=>2,'name'=>\App\Support\RapidCalcSilos::CATEGORIES[$categoryKey]['label'],'item'=>\App\Support\RapidCalcSilos::url($categoryKey)];$rcCategoryBreadcrumb[]=['@type'=>'ListItem','position'=>3,'name'=>$group['label'],'item'=>$canonicalUrl];}
@endphp
@push('structured-data')
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'CollectionPage','name'=>$group['label'].' Calculators','url'=>$canonicalUrl,'description'=>$seoDescription,'mainEntity'=>['@type'=>'ItemList','itemListElement'=>$rcList]],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$rcCategoryBreadcrumb],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<section class="shell rc-category-page"><nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / @isset($topicKey)<a href="{{ \App\Support\RapidCalcSilos::url($categoryKey) }}">{{ \App\Support\RapidCalcSilos::CATEGORIES[$categoryKey]['label'] }}</a> / @endisset<span aria-current="page">{{ $group['label'] }}</span></nav><header class="page-head"><span class="eyebrow">FREE ONLINE TOOLS</span><h1>{{ $group['label'] }} Calculators</h1><p>{{ $group['description'] }}</p><p class="rc-category-intro">{{ $group['intro'] }}</p></header>@unless(isset($topicKey))<div class="rc-hub-grid">@foreach(\App\Support\RapidCalcSilos::topics($categoryKey) as $key=>$topic)<a class="rc-hub-card" href="{{ \App\Support\RapidCalcSilos::topicUrl($categoryKey,$key) }}"><strong>{{ $topic['label'] }}</strong><p>{{ $topic['description'] }}</p><span>{{ $topic['items']->count() }} calculators →</span></a>@endforeach</div>@endunless
@include('components.rapidcalc-ad',['placement'=>'category_content'])
<p>{{ $group['items']->count() }} available calculators</p><div class="rc-hub-tool-grid">@foreach($group['items'] as $page)<article class="rc-hub-tool">@include('components.rapidcalc-tool-icon',['engine'=>$page->engine])<h2><a href="{{ \App\Support\RapidCalcUrl::page($page) }}">{{ $page->title }}</a></h2><p>{{ $page->description }}</p><a href="{{ \App\Support\RapidCalcUrl::page($page) }}">Open calculator →</a></article>@endforeach</div></section>
@include('components.rapidcalc-hubs')
@endsection
