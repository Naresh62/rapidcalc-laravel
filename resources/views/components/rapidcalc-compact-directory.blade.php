@php($rcDirectoryGroups=\App\Support\RapidCalcSilos::groups())
<section class="shell rc-compact-directory" id="calculators" data-compact-directory>
 <header><h2>Find the right calculator</h2><p>Quick answers for everyday questions.</p></header>
 <label class="home-sr-only" for="rc-directory-search">Search this directory by name or topic</label><input type="search" id="rc-directory-search" placeholder="Search this directory…" autocomplete="off" maxlength="200">
 <div class="rc-directory-filters" role="group" aria-label="Calculator categories"><button type="button" data-directory-category="all" aria-pressed="true">All tools</button>@foreach($rcDirectoryGroups as $key=>$group)@if($group['items']->isNotEmpty())<button type="button" data-directory-category="{{ $key }}" aria-pressed="false">{{ $group['label'] }}</button>@endif @endforeach</div>
 {{-- V170 empty directory message --}}
 @if(collect($rcDirectoryGroups)->every(fn($group) => $group['items']->isEmpty()))
 <p>More tools are on the way.</p>
 @endif
 <p class="rc-directory-status" role="status" aria-live="polite"></p>
 @foreach($rcDirectoryGroups as $key=>$group)@if($group['items']->isNotEmpty())
 <section class="rc-directory-group" data-directory-group="{{ $key }}" aria-labelledby="rc-directory-{{ $key }}"><div class="rc-directory-heading"><h3 id="rc-directory-{{ $key }}">{{ $group['label'] }} <small>{{ $group['items']->count() }}</small></h3><a href="{{ \App\Support\RapidCalcSilos::url($key) }}">View all <span class="home-sr-only">{{ $group['label'] }} calculators</span><span aria-hidden="true">→</span></a></div>
 <ul>@foreach($group['items']->sortBy('title',SORT_NATURAL|SORT_FLAG_CASE) as $page)<li data-directory-item data-search="{{ strtolower($page->title.' '.$page->description.' '.$page->engine.' '.$group['label']) }}"><a href="{{ \App\Support\RapidCalcUrl::page($page) }}"><span class="rc-directory-icon">@include('components.rapidcalc-tool-icon',['engine'=>$page->engine])</span><span>{{ $page->title }}</span><span class="rc-directory-arrow" aria-hidden="true">→</span></a></li>@endforeach</ul>
 <button type="button" class="rc-directory-more" hidden>Show more</button></section>
 @endif @endforeach
 <p class="rc-directory-empty" hidden>No matching calculators. Try another name or category.</p>
</section>
