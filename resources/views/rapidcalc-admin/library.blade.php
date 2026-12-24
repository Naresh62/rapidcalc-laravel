@extends('rapidcalc-admin.layout')
@section('content')
@php $canPublish=\App\Support\CalculatorGroveAccess::allows(auth()->user(),$isPages?'calculators.publish':'guides.publish'); @endphp
<div class="page-heading"><div><span class="eyebrow">CONTENT WORKSPACE</span><h1>{{ $isPages ? 'Calculator library' : 'Guides & tutorials' }}</h1><p class="muted">Find, review and manage your published content and drafts.</p></div><a class="button primary" href="{{ route($isPages ? 'rapidcalc.admin.create' : 'rapidcalc.admin.guides.create') }}">＋ {{ $isPages ? 'Add calculator' : 'Add guide' }}</a></div>
<nav class="rc-library-tabs" aria-label="Content type">@if(\App\Support\CalculatorGroveAccess::allows(auth()->user(),'calculators'))<a href="{{ route('rapidcalc.admin.index') }}" @if($isPages) aria-current="page" @endif>Calculators</a>@endif @if(\App\Support\CalculatorGroveAccess::allows(auth()->user(),'guides'))<a href="{{ route('rapidcalc.admin.guides.index') }}" @if(!$isPages) aria-current="page" @endif>Guides</a>@endif @if(\App\Support\CalculatorGroveAccess::allows(auth()->user(),'blog'))<a href="{{ route('rapidcalc.admin.blog.index') }}">Blog</a>@endif</nav>
<div class="stats-grid rc-library-stats" aria-label="Full library totals">
@foreach(['total'=>'Total','published'=>'Published','draft'=>'Drafts'] as $key=>$label)<div class="panel stat"><span class="stat-label">{{ $label }}</span><strong>{{ $counts[$key] }}</strong><small>All {{ $isPages ? 'calculators' : 'guides' }}</small></div>@endforeach
</div>
<section class="panel rc-library" aria-label="Manage content">
<form method="get" action="{{ route($isPages ? 'rapidcalc.admin.index' : 'rapidcalc.admin.guides.index') }}" class="rc-library-filters">
<div class="rc-library-search"><label for="rc-library-q">Search</label><input id="rc-library-q" type="search" name="q" maxlength="120" value="{{ $filters['q'] ?? '' }}" placeholder="Title, URL slug{{ $isPages ? ' or engine' : '' }}"></div>
<div><label for="rc-library-status">Status</label><select id="rc-library-status" name="status">@foreach(['all'=>'All statuses','published'=>'Published','draft'=>'Draft'] as $value=>$label)<option value="{{ $value }}" @selected(($filters['status'] ?? 'all') === $value)>{{ $label }}</option>@endforeach</select></div>
@if($isPages)
<div><label for="rc-library-category">Category</label><select id="rc-library-category" name="category"><option value="">All categories</option>@foreach(['utility','math','finance','health','everyday','construction','converters','science','sports'] as $value)<option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ ucfirst($value) }}</option>@endforeach</select></div>
<div><label for="rc-library-engine">Engine</label><select id="rc-library-engine" name="engine"><option value="">All engines</option>@foreach($engines as $engine)<option value="{{ $engine }}" @selected(($filters['engine'] ?? '') === $engine)>{{ $engine }}</option>@endforeach</select></div>
@endif
<div><label for="rc-library-sort">Sort</label><select id="rc-library-sort" name="sort">@foreach(['title'=>'Title A–Z','recent'=>'Recently updated','oldest'=>'Oldest update','drafts'=>'Drafts first'] as $value=>$label)<option value="{{ $value }}" @selected(($filters['sort'] ?? 'title') === $value)>{{ $label }}</option>@endforeach</select></div>
<div><label for="rc-library-limit">Per page</label><select id="rc-library-limit" name="per_page">@foreach([25,50,100] as $value)<option value="{{ $value }}" @selected((int)($filters['per_page'] ?? 25) === $value)>{{ $value }}</option>@endforeach</select></div>
<div class="rc-filter-actions"><button class="button primary" type="submit">Apply filters</button><a class="button" href="{{ route($isPages ? 'rapidcalc.admin.index' : 'rapidcalc.admin.guides.index') }}">Reset</a></div>
</form>
<p class="rc-library-summary">{{ $items->total() }} matching {{ $isPages ? 'calculators' : 'guides' }} · showing {{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}. @if($canPublish) Selection applies to this page only. @endif</p>
<form method="post" action="{{ route('rapidcalc.admin.library.bulk',$kind) }}" @if($canPublish) id="rc-admin-bulk" @endif>
@csrf
@if($canPublish)<div class="rc-bulk-toolbar">
<label class="rc-select-page"><input type="checkbox" id="rc-select-page"> Select this page</label>
<span id="rc-selected-count" role="status" aria-live="polite">0 selected</span>
<label for="rc-bulk-action" class="sr-only">Bulk action</label><select name="action" id="rc-bulk-action" required><option value="">Choose action</option><option value="publish">Publish selected</option><option value="draft">Move selected to draft</option></select>
<button type="submit" class="button primary" id="rc-bulk-apply">Apply to selected</button><button type="button" class="button" id="rc-clear-selection">Clear selection</button>
<button type="button" class="button" id="rc-copy-urls">Copy live URLs</button>
</div>
<p id="rc-bulk-message" role="status" aria-live="polite" class="muted"></p>
<noscript><p>Select rows below, choose an action and submit. JavaScript is needed for select-page, URL copy and the confirmation prompt.</p></noscript>@endif
<div class="rc-library-list">
@forelse($items as $item)
@php
$editRoute=$isPages?'rapidcalc.admin.edit':'rapidcalc.admin.guides.edit';
$previewRoute=$isPages?'rapidcalc.admin.preview':'rapidcalc.admin.guides.preview';
$publicUrl=$item->published?($isPages?\App\Support\RapidCalcUrl::page($item):$item->publicUrl()):'';
@endphp
<article class="rc-library-row {{ $canPublish ? '' : 'rc-row-read-only' }}">
@if($canPublish)<div class="rc-row-select"><input type="checkbox" name="ids[]" value="{{ $item->id }}" id="rc-row-{{ $item->id }}" data-rc-row data-live-url="{{ $publicUrl }}"><label for="rc-row-{{ $item->id }}" class="sr-only">Select {{ $item->title }}</label><input type="hidden" name="versions[{{ $item->id }}]" value="{{ $item->getRawOriginal('updated_at') }}"></div>@endif
<div class="rc-row-title">@if($canPublish||!$item->published)<a class="page-title" href="{{ route($editRoute,$item) }}">{{ $item->title }}</a>@else<span class="page-title">{{ $item->title }}</span>@endif<span class="page-path">{{ $isPages ? ($item->public_path ?? '/'.$item->slug.'/') : '/guides/'.$item->slug.'/' }}</span><small>{{ $isPages ? ucfirst($item->category).' · '.$item->engine : 'Guide' }} · Updated {{ $item->updated_at->copy()->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} (IST)</small></div>
<span class="status-badge {{ $item->published ? 'published' : 'draft' }}">{{ $item->published ? 'Published' : 'Draft' }}</span>
<div class="rc-row-actions"><a class="button button-small" href="{{ route($previewRoute,$item) }}" target="_blank" rel="noopener">Preview ↗</a>@if($canPublish||!$item->published)<a class="button button-small" href="{{ route($editRoute,$item) }}">Edit</a>@endif
@if($item->published)<a class="button button-small" href="{{ $publicUrl }}" target="_blank" rel="noopener">Live ↗</a>@endif</div>
</article>
@empty<p class="empty-state">No matching content. Reset the filters or add a new draft.</p>@endforelse
</div>
</form>
<nav class="rc-library-pagination" aria-label="Library pages">@if($items->previousPageUrl())<a class="button" href="{{ $items->previousPageUrl() }}">← Previous</a>@endif<span>Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>@if($items->nextPageUrl())<a class="button" href="{{ $items->nextPageUrl() }}">Next →</a>@endif</nav>
</section>
@if($canPublish)<p class="help-note">Preview drafts before publishing. Bulk actions change publication status only; titles, content, engines and canonical URLs are preserved.</p>@endif
@endsection
