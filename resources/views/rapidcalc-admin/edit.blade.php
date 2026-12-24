@extends('rapidcalc-admin.layout')
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('rapidcalc.admin.index') }}">← Calculator library</a><h1>{{ $page ? 'Edit calculator' : 'Add calculator' }}</h1><p class="muted">{{ $page ? $page->title : 'Create a page using an approved calculation engine.' }}</p></div>
@if($page)<a class="button" href="{{ route('rapidcalc.admin.preview',$page) }}" target="_blank" rel="noopener">Preview saved page ↗</a>@endif</div>
<form method="post" action="{{ $page ? route('rapidcalc.admin.update',$page) : route('rapidcalc.admin.store') }}" id="calculator-editor">
@csrf
@if($page) @method('PUT')<input type="hidden" name="updated_at" value="{{ old('updated_at',$page->getRawOriginal('updated_at')) }}"> @endif
<div class="editor-layout"><div class="editor-main">
<section class="panel editor-panel" id="page-details"><div class="section-title"><span class="section-number">01</span><div><h2>Page details</h2><p class="muted">The title and short introduction visitors see first.</p></div></div>
<div class="field"><label for="title">Calculator title <span>Required</span></label><input id="title" name="title" maxlength="200" value="{{ old('title',$page ? $page->title : '') }}" required placeholder="e.g. Time Calculator"></div>
<div class="field"><label for="description">Short introduction</label><textarea id="description" name="description" maxlength="1000" rows="3" required placeholder="Explain what this calculator does and who it helps.">{{ old('description',$page ? $page->description : '') }}</textarea></div>
@if(!$page)<div class="two-columns"><div class="field"><label for="slug">URL slug</label><input id="slug" name="slug" maxlength="160" value="{{ old('slug') }}" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="time-calculator" required><small>Lowercase letters, numbers and hyphens.</small></div><div class="field"><label for="category">Category</label><select id="category" name="category">@foreach(['utility','math','finance','health','everyday','construction','converters','science','sports'] as $category)<option value="{{ $category }}" @selected(old('category','utility')===$category)>{{ \App\Support\RapidCalcSilos::CATEGORIES[$category]['label'] ?? ucfirst($category) }}</option>@endforeach</select></div></div>
@else<div class="url-note"><span>Public URL · locked</span><a href="{{ \App\Support\RapidCalcUrl::page($page) }}" target="_blank" rel="noopener">{{ \App\Support\RapidCalcUrl::page($page) }}</a><small>Draft public URLs return 404; use saved preview above.</small></div>@endif
</section>
<section class="panel editor-panel" id="seo-settings"><div class="section-title"><span class="section-number">02</span><div><h2>Search appearance</h2><p class="muted">Set a useful title and description for search engines.</p></div></div>
<div class="field"><label for="seo_title">SEO title <span id="seo-title-count"></span></label><input id="seo_title" name="seo_title" maxlength="255" value="{{ old('seo_title',$page ? $page->seo_title : '') }}" required></div>
<div class="field"><label for="seo_description">SEO description <span id="seo-description-count"></span></label><textarea id="seo_description" name="seo_description" maxlength="500" rows="3" required>{{ old('seo_description',$page ? $page->seo_description : '') }}</textarea></div>
<div class="search-preview"><span class="preview-caption">ILLUSTRATIVE SEARCH PREVIEW</span><span class="preview-site">RapidCalc</span><span class="preview-title" id="preview-title"></span><p id="preview-description"></p><small>Google may show different text. Character counts are guidance, not ranking scores.</small></div>
</section>
<section class="panel editor-panel" id="guide-content"><div class="section-title"><span class="section-number">03</span><div><h2>Guide & FAQs</h2><p class="muted">Instructions, methodology, examples and answers.</p></div></div>
<p class="field-help">Use plain text. For FAQ accordions, put each question ending in “?” on its own line, followed by the answer. Separate question blocks with a blank line.</p>
<?php $sections=old('sections',$page ? $page->sections : [['heading'=>'How to use this calculator','body'=>''],['heading'=>'Formula and methodology','body'=>''],['heading'=>'Example','body'=>''],['heading'=>'Accuracy and limitations','body'=>''],['heading'=>'Frequently asked questions','body'=>'']]); $nextSection=empty($sections) ? 0 : max(array_map('intval',array_keys($sections)))+1; ?>
<div id="guide-editor" data-next="{{ $nextSection }}">
@foreach($sections as $i=>$section)
<fieldset class="content-section"><legend>Content section {{ $loop->iteration }}</legend><div class="field"><label for="heading-{{ $i }}">Section heading</label><input id="heading-{{ $i }}" name="sections[{{ $i }}][heading]" maxlength="180" value="{{ $section['heading'] }}" required></div><div class="field"><label for="body-{{ $i }}">Content</label><textarea id="body-{{ $i }}" name="sections[{{ $i }}][body]" maxlength="12000" rows="7" required>{{ $section['body'] }}</textarea></div><button type="button" class="text-button danger" data-remove>Remove section</button></fieldset>
@endforeach
</div>
<div class="section-controls"><button type="button" class="button" id="add-section">＋ Add section</button><span id="section-count" class="field-help" role="status"></span></div>
</section>
</div><aside class="editor-aside">
<section class="panel editor-panel"><h2>Publishing</h2><p class="muted">Save, review and publish.</p>@if(\App\Support\CalculatorGroveAccess::allows(auth()->user(),'calculators.publish'))<label class="publish-switch"><input type="checkbox" name="published" value="1" id="published" @checked(old('published',$errors->any() ? false : ($page ? $page->published : false)))><span><strong>Published</strong><small>Visible on the public website</small></span></label>@else<p class="field-help">Draft only. A content manager or owner can publish after review.</p>@endif<p class="field-help">Leave unchecked to save as draft. Preview shows the last saved version.</p><div class="divider"></div><div class="field"><label for="engine">Calculation engine</label><select id="engine" name="engine">@foreach(\App\Support\RapidCalcRegistry::all() as $key=>$engine)<option value="{{ $key }}" @selected(old('engine',$page ? $page->engine : '')===$key)>{{ $engine['label'] }}</option>@endforeach</select></div><div class="engine-note"><strong>Changing engines?</strong><p>First unpublish and save. Change the approved engine while draft, save and preview. Publish in a separate save.</p></div></section>
<nav class="panel editor-panel section-nav" aria-label="Editor sections"><h2>On this page</h2><a href="#page-details">01 · Page details</a><a href="#seo-settings">02 · Search appearance</a><a href="#guide-content">03 · Guide & FAQs</a></nav>
</aside></div>
<div class="savebar"><span id="editor-state" role="status">Save to apply your changes.</span><div><a class="button" href="{{ route('rapidcalc.admin.index') }}">Back to library</a><button class="button primary" type="submit">Save calculator</button></div></div>
</form>
@endsection
