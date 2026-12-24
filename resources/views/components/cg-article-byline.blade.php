<div class="cg-editorial-meta cg-author-meta">
 <div class="cg-author-identity">
  <span class="cg-author-avatar" aria-hidden="true">{{ $authorMeta['@type']==='Organization' ? 'G' : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($authorMeta['name'],0,1)) }}</span>
  <div>
   <span class="cg-author-name">By @if(!empty($authorMeta['url']))<a href="{{ $authorMeta['url'] }}">{{ $authorMeta['name'] }}</a>@else{{ $authorMeta['name'] }}@endif</span>
   @if($article->published && $article->published_at)<span class="cg-author-date">Published <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('j M Y') }}</time></span>@endif
  </div>
 </div>
 <span>Updated <time datetime="{{ $article->updated_at->toDateString() }}">{{ $article->updated_at->format('j M Y') }}</time></span>
 <span>{{ $readingMinutes }} min read</span>
 @if($article->reviewed_by_name && $article->reviewed_at)<span class="cg-author-reviewed">Reviewed by {{ $article->reviewed_by_name }} <time datetime="{{ $article->reviewed_at->toDateString() }}">{{ $article->reviewed_at->format('j M Y') }}</time></span>@endif
</div>
