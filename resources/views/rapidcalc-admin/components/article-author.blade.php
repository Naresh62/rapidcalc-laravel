@php
 $authorAccess = \App\Support\CalculatorGroveAuthors::class;
 $defaultAuthor = $article ? $authorAccess::displayName($article) : ($authorAccess::publicName(auth()->user()) ?? $authorAccess::BRAND);
 $authorChoices = $authorAccess::options();
@endphp
<div class="field">
 @if($authorAccess::canAssign(request()))
  <label for="author_assignment">Public author</label>
  <select id="author_assignment" name="author_assignment">
   @if($article)<option value="keep" @selected(old('author_assignment','keep')==='keep')>Keep: {{ $defaultAuthor }}</option>@else<option value="auto" @selected(old('author_assignment','auto')==='auto')>My assigned public name: {{ $defaultAuthor }}</option>@endif
   <option value="brand" @selected(old('author_assignment')==='brand')>CalculatorGrove (organization)</option>
   @foreach($authorChoices as $choice)<option value="{{ $choice->id }}" @selected((string)old('author_assignment')===(string)$choice->id)>{{ $choice->public_author_name }}</option>@endforeach
  </select>
  <small>Only the owner can reassign a byline. Assign the actual contributor, or use the brand. Assignment to an Author account gives that author access to this article.</small>
 @else
  <label>Public author</label>
  <p><strong>{{ $defaultAuthor }}</strong></p>
  <small>{{ $article ? 'Saved author attribution is retained when another editor saves or publishes.' : 'Set automatically from your owner-approved public display name.' }} Login details are not displayed.</small>
 @endif
</div>
@if($authorAccess::canReview(request()))
 <div class="field">
  <label class="publish-switch"><input type="checkbox" name="confirm_review" value="1" @checked(old('confirm_review',false))><span><strong>Confirm independent human review</strong><small>Reviewed by {{ $authorAccess::publicName(auth()->user()) }}. Check only after reviewing this version for accuracy. Saving without reconfirming clears an earlier review; author and reviewer must be different assigned people.</small></span></label>
 </div>
@elseif($article?->reviewed_by_name)
 <p class="muted">Existing review will be cleared if this article is saved without a new named reviewer confirmation.</p>
@endif
