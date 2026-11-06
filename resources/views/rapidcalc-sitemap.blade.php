{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url><loc>{{ route('rapidcalc.home') }}</loc></url>
<url><loc>{{ rtrim(url('/guides'),'/').'/' }}</loc></url>
@foreach($pages as $page)<url><loc>{{ \App\Support\RapidCalcUrl::page($page) }}</loc><lastmod>{{ $page->updated_at->toAtomString() }}</lastmod></url>@endforeach
@foreach($guides ?? [] as $guide)<url><loc>{{ $guide->publicUrl() }}</loc><lastmod>{{ $guide->updated_at->toAtomString() }}</lastmod></url>@endforeach
</urlset>
