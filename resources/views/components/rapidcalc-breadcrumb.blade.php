@php
$rcSilo=\App\Support\RapidCalcSilos::category($calculator);$rcSiloLabel=\App\Support\RapidCalcSilos::CATEGORIES[$rcSilo]['label'];
$rcTopic=\App\Support\RapidCalcSilos::topic($calculator);
$rcBreadcrumb=[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('rapidcalc.home')],['@type'=>'ListItem','position'=>2,'name'=>$rcSiloLabel,'item'=>\App\Support\RapidCalcSilos::url($rcSilo)],['@type'=>'ListItem','position'=>$rcTopic?4:3,'name'=>$calculator['title'],'item'=>$calculator['public_url']]];
if($rcTopic)array_splice($rcBreadcrumb,2,0,[['@type'=>'ListItem','position'=>3,'name'=>\App\Support\RapidCalcSilos::TOPICS[$rcSilo][$rcTopic][0],'item'=>\App\Support\RapidCalcSilos::topicUrl($rcSilo,$rcTopic)]]);
@endphp
<nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / <a href="{{ \App\Support\RapidCalcSilos::url($rcSilo) }}">{{ $rcSiloLabel }}</a> / @if($rcTopic)<a href="{{ \App\Support\RapidCalcSilos::topicUrl($rcSilo,$rcTopic) }}">{{ \App\Support\RapidCalcSilos::TOPICS[$rcSilo][$rcTopic][0] }}</a> / @endif<span aria-current="page">{{ $calculator['title'] }}</span></nav>
@push('structured-data')<script type="application/ld+json">{!! json_encode(['@'.'context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$rcBreadcrumb],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES) !!}</script>@endpush
