@if(count($entries)>0)
<nav class="cg-editorial-toc" aria-label="Article contents">
 <h2>Contents</h2>
 @foreach($entries as $entry)<a href="#{{ $entry['id'] }}">{{ $entry['heading'] }}</a>@endforeach
</nav>
@endif
