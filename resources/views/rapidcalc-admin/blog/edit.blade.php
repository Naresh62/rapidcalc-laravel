@extends('rapidcalc-admin.layout')
@section('content')
@php $publisher=\App\Support\CalculatorGroveAccess::allows(auth()->user(),'blog.publish'); @endphp
<div class="page-heading"><div><a class="back-link" href="{{ route('rapidcalc.admin.blog.index') }}">← Blog articles</a><h1>{{ $post?'Edit article':'New article' }}</h1></div>@if($post)<a class="button" href="{{ route('rapidcalc.admin.blog.preview',$post) }}" target="_blank" rel="noopener">Preview saved version ↗</a>@endif</div>
<form method="post" action="{{ $post?route('rapidcalc.admin.blog.update',$post):route('rapidcalc.admin.blog.store') }}">@csrf @if($post)@method('PUT')<input type="hidden" name="updated_at" value="{{ $post->getRawOriginal('updated_at') }}">@endif
<div class="cg-blog-editor"><div class="panel cg-team-panel cg-team-form">
<div class="field"><label for="title">Article title</label><input id="title" required maxlength="200" name="title" value="{{ old('title',$post?->title) }}"></div>
@if(!$post)<div class="field"><label for="slug">URL slug</label><input id="slug" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="160" value="{{ old('slug') }}"><small>Lowercase words separated with hyphens; the URL remains stable after creation.</small></div>@else<p class="muted">URL: /blog/{{ $post->slug }}/</p>@endif
<div class="field"><label for="excerpt">Summary</label><textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" required>{{ old('excerpt',$post?->excerpt) }}</textarea></div>
<div class="field"><label for="body">Article content (Markdown)</label><textarea id="body" name="body" rows="20" maxlength="100000" required>{{ old('body',$post?->body) }}</textarea><small>Use ## for headings, lists, **bold**, and normal links. HTML is stripped.</small></div>
<div class="field"><label for="author_name">Author display name</label><input id="author_name" name="author_name" maxlength="180" value="{{ old('author_name',$post?->author_name) }}"></div>
</div><aside class="panel cg-team-panel cg-team-form"><h2>Search & publishing</h2>
<div class="field"><label for="seo_title">SEO title</label><input id="seo_title" name="seo_title" maxlength="200" required value="{{ old('seo_title',$post?->seo_title) }}"></div>
<div class="field"><label for="seo_description">Meta description</label><textarea id="seo_description" name="seo_description" rows="4" maxlength="500" required>{{ old('seo_description',$post?->seo_description) }}</textarea></div>
<div class="field"><label for="related_calculator_id">Related calculator</label><select id="related_calculator_id" name="related_calculator_id"><option value="">None</option>@foreach($calculators as $calculator)<option value="{{ $calculator->id }}" @selected((string)old('related_calculator_id',$post?->related_calculator_id)===(string)$calculator->id)>{{ $calculator->title }}</option>@endforeach</select></div>
@if($publisher)<label class="publish-switch"><input type="checkbox" name="published" value="1" @checked(old('published',$post?->published??false))><span>Published</span></label>@else<p class="muted">Draft only. Publish is available to a manager or owner.</p>@endif
<button class="button primary" type="submit">Save article</button>
</aside></div></form>
@endsection
