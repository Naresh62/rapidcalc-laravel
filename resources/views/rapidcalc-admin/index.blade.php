@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><span class="eyebrow">WORKSPACE OVERVIEW</span><h1>Calculator library</h1><p class="muted">Your calculators, content and publishing—all in one place.</p></div><a class="button primary" href="{{ route('rapidcalc.admin.create') }}">＋ Add calculator</a></div>
<div class="stats-grid" aria-label="Library summary">
 <div class="panel stat"><span class="stat-label">Total calculators</span><strong>{{ $pages->count() }}</strong><small>Across all categories</small></div>
 <div class="panel stat"><span class="stat-label"><i class="live-dot"></i> Published</span><strong>{{ $pages->where('published',true)->count() }}</strong><small>Visible on the website</small></div>
 <div class="panel stat"><span class="stat-label"><i class="draft-dot"></i> Drafts</span><strong>{{ $pages->where('published',false)->count() }}</strong><small>Ready for your review</small></div>
 <div class="panel stat"><span class="stat-label">Approved engines</span><strong>{{ count(\App\Support\RapidCalcRegistry::all()) }}</strong><small>Available calculation types</small></div>
</div>
<section class="panel library-panel">
 <div class="panel-heading"><div><h2>All calculators</h2><p class="muted">Edit a page or preview its saved content.</p></div><span class="count-label">{{ $pages->count() }} pages</span></div>
 <div class="filter-row"><div class="search-field"><label class="sr-only" for="page-search">Search calculators</label><input id="page-search" type="search" placeholder="Search by name, URL or engine…"></div><div class="filter-select"><label class="sr-only" for="page-filter">Filter by status</label><select id="page-filter"><option value="all">All statuses</option><option value="published">Published</option><option value="draft">Draft</option></select></div></div>
 <div class="library-table">
 <div class="table-header"><span>CALCULATOR</span><span>ENGINE</span><span>STATUS</span><span>ACTIONS</span></div>
 @foreach($pages as $page)
 <article class="calculator-row" data-page-row data-search="{{ strtolower($page->title.' '.$page->slug.' '.$page->engine) }}" data-status="{{ $page->published ? 'published' : 'draft' }}">
  <div class="calculator-name"><span class="tool-symbol" aria-hidden="true">{{ ['ratio'=>'÷','percentage'=>'%','time'=>'◷'][$page->engine] ?? 'ƒ' }}</span><div><a href="{{ route('rapidcalc.admin.edit',$page) }}" class="page-title">{{ $page->title }}</a><span class="page-path">{{ $page->public_path ?? \App\Support\RapidCalcUrl::path($page->category,$page->slug) }}</span></div></div>
  <div class="engine-cell"><span class="mobile-label">Engine</span><span class="engine-badge">{{ $page->engine }}</span></div>
  <div class="status-cell"><span class="status-badge {{ $page->published ? 'published' : 'draft' }}">{{ $page->published ? 'Published' : 'Draft' }}</span></div>
  <div class="row-actions"><a class="button button-small" href="{{ route('rapidcalc.admin.preview',$page) }}" target="_blank" rel="noopener" aria-label="Preview saved {{ $page->title }}">Preview ↗</a><a class="button button-small edit-link" href="{{ route('rapidcalc.admin.edit',$page) }}" aria-label="Edit {{ $page->title }}">Edit</a></div>
 </article>
 @endforeach
 </div>
 <p id="library-empty" class="empty-state" @if($pages->isNotEmpty()) hidden @endif>No calculators match. Adjust the search or add a calculator.</p>
 <div class="library-bottom"><span id="visible-count" role="status" aria-live="polite">Showing {{ $pages->count() }} calculators</span><span>Changes appear after you save.</span></div>
</section>
<div class="help-note"><strong>One shared layout. Separate calculation engines.</strong><p>New calculators use an approved engine. Each page keeps its own URL, SEO fields and guide content.</p></div>
@endsection
