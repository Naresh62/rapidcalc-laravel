@php
$rcMenuGroups=[];
foreach(\App\Support\RapidCalcSilos::groups() as $key=>$info){$rcMenuGroups[$key]=['label'=>$info['label'],'icon'=>$key==='everyday'?'everyday':$key,'items'=>$info['items']];}
@endphp
<section id="rc-category-source" hidden aria-label="Calculator categories">
<label class="rc-menu-search-label" for="rc-menu-search">Find a calculator</label><input type="search" id="rc-menu-search" class="rc-menu-search" placeholder="Search calculators…" autocomplete="off">
<h3 class="rc-category-heading">Categories</h3>
<div class="rc-category-groups">
@foreach($rcMenuGroups as $rcGroup=>$rcInfo)
@if(count($rcInfo['items']))
<details class="rc-category-group"><summary>{{-- RapidCalc eight category icons V64 --}}@if(in_array($rcGroup,['construction','converters','science','sports'],true))<span class="rc-category-icon" aria-hidden="true">@include('components.rapidcalc-tool-icon',['engine'=>['construction'=>'volume','converters'=>'ratio','science'=>'sphere','sports'=>'speed-distance-time'][$rcGroup]])</span>@else<span class="rc-category-icon" data-menu-icon="{{ $rcInfo['icon'] }}" aria-hidden="true"></span>@endif<span>{{ $rcInfo['label'] }}</span><span class="rc-category-count">{{ count($rcInfo['items']) }}</span><svg class="rc-category-chevron" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="m9 5 7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></summary><ul><li><a href="{{ \App\Support\RapidCalcSilos::url($rcGroup) }}">Browse all {{ $rcInfo['label'] }} calculators →</a></li>
@foreach($rcInfo['items'] as $rcMenuPage)<li><a href="{{ \App\Support\RapidCalcUrl::page($rcMenuPage) }}" data-menu-calculator>{{ $rcMenuPage->title }}</a></li>@endforeach
</ul></details>
@endif
@endforeach
</div><p class="rc-menu-empty" role="status" hidden>No matching calculators.</p>
</section>
