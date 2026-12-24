@if($relatedCalculator)
 <aside class="cg-editorial-tool {{ ($compact ?? false) ? 'cg-editorial-tool-compact' : '' }}" aria-label="Related calculator">
  <div><p class="cg-article-label">Related calculator</p><h2>{{ $relatedCalculator->title }}</h2>
  @if(!($compact ?? false) && $relatedCalculator->description)<p>{{ $relatedCalculator->description }}</p>@endif</div>
  <a href="{{ \App\Support\RapidCalcUrl::page($relatedCalculator) }}" class="cg-editorial-button">Open calculator <span aria-hidden="true">→</span></a>
 </aside>
@endif
