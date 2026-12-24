@php
// CalculatorGrove curated related links V148.1
$rcPreferred = config('rapidcalc_engines.'.($calculator['engine'] ?? '').'.related', []);
if (is_array($rcPreferred) && count($rcPreferred)) {
    $rcRelated = \App\Models\RapidCalcPage::where('published', true)
        ->whereIn('engine', $rcPreferred)
        ->where('slug', '!=', $calculator['slug'])
        ->orderBy('title')
        ->get(['id','title','description','slug','category','engine','public_path','published','updated_at'])
        ->sortBy(fn($page) => array_search($page->engine, $rcPreferred, true))
        ->unique('engine')->take(6)->values();
    if ($rcRelated->isEmpty()) $rcRelated=\App\Support\RapidCalcSilos::related($calculator);
} else {
    $rcRelated=\App\Support\RapidCalcSilos::related($calculator);
}
// /CalculatorGrove curated related links V148.1
$rcTopic=\App\Support\RapidCalcSilos::category($calculator);
$rcSubtopic=\App\Support\RapidCalcSilos::topic($calculator);
$rcGuides=\App\Models\RapidCalcGuide::where('published',true)->where('related_calculator_id',$calculator['id'])->orderBy('title')->limit(3)->get();
@endphp
<section class="rc-silo-related rc-related-v167" aria-labelledby="rc-related-heading">
 <header class="rc-related-head"><div><span class="rc-related-kicker">KEEP EXPLORING</span><h2 id="rc-related-heading">Related calculators</h2></div><a class="rc-related-browse" href="{{ $rcSubtopic ? \App\Support\RapidCalcSilos::topicUrl($rcTopic,$rcSubtopic) : \App\Support\RapidCalcSilos::url($rcTopic) }}">{{ $rcSubtopic ? \App\Support\RapidCalcSilos::TOPICS[$rcTopic][$rcSubtopic][0] : \App\Support\RapidCalcSilos::CATEGORIES[$rcTopic]['label'] }} <span aria-hidden="true">→</span></a></header>
 @if($rcRelated->isNotEmpty())<ul class="rc-related-grid">@foreach($rcRelated as $page)<li><a class="rc-related-card" href="{{ \App\Support\RapidCalcUrl::page($page) }}"><span class="rc-related-icon">@include('components.rapidcalc-tool-icon',['engine'=>$page->engine])</span><span class="rc-related-name">{{ $page->title }}</span><span class="rc-related-arrow" aria-hidden="true">↗</span></a></li>@endforeach</ul>@endif
 @if($rcGuides->isNotEmpty())<div class="rc-related-guides"><h3>Helpful guides</h3><ul>@foreach($rcGuides as $guide)<li><a href="{{ $guide->publicUrl() }}">{{ $guide->title }} <span aria-hidden="true">→</span></a></li>@endforeach</ul></div>@endif
 <a class="rc-related-all" href="{{ \App\Support\RapidCalcSilos::url($rcTopic) }}">All {{ \App\Support\RapidCalcSilos::CATEGORIES[$rcTopic]['label'] }} calculators <span aria-hidden="true">→</span></a>
</section>
