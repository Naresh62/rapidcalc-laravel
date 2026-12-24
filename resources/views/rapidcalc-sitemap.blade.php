{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url><loc>{{ route('rapidcalc.home') }}</loc></url>
{{-- CalculatorGrove information pages V162 --}}
@foreach(['cg.info.about','cg.info.privacy','cg.info.disclaimer','cg.info.editorial','cg.info.terms'] as $cgInfoRoute)<url><loc>{{ route($cgInfoRoute) }}</loc></url>@endforeach
<url><loc>{{ rtrim(url('/guides'),'/').'/' }}</loc></url>
@foreach(\App\Support\RapidCalcSilos::groups() as $rcKey=>$rcGroup) @if($rcGroup['items']->isNotEmpty())<url><loc>{{ \App\Support\RapidCalcSilos::url($rcKey) }}</loc></url>@endif @endforeach
{{-- RapidCalc topic hubs V166 --}}
@foreach(\App\Support\RapidCalcSilos::groups() as $rcCategory=>$rcGroup) @foreach(\App\Support\RapidCalcSilos::topics($rcCategory) as $rcTopic=>$rcTopicGroup)<url><loc>{{ \App\Support\RapidCalcSilos::topicUrl($rcCategory,$rcTopic) }}</loc></url>@endforeach @endforeach
@foreach($pages as $page)<url><loc>{{ \App\Support\RapidCalcUrl::page($page) }}</loc><lastmod>{{ $page->updated_at->toAtomString() }}</lastmod></url>@endforeach
@foreach($guides ?? [] as $guide)<url><loc>{{ $guide->publicUrl() }}</loc><lastmod>{{ $guide->updated_at->toAtomString() }}</lastmod></url>@endforeach
@if(isset($posts) && $posts->isNotEmpty())<url><loc>{{ rtrim(url('/blog'),'/').'/' }}</loc></url>@endif
@foreach($posts ?? [] as $post)<url><loc>{{ $post->publicUrl() }}</loc><lastmod>{{ $post->updated_at->toAtomString() }}</lastmod></url>@endforeach
</urlset>
