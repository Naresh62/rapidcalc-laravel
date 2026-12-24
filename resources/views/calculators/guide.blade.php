<?php /* RapidCalc Existing FAQ V42.1: reuse rc-faq markup and existing styles. */ ?>
<?php $guideSections = $calculator['sections'] ?? []; ?>
<div class="rc-guide-layout">
  <nav class="rc-guide-nav" aria-label="On this page">
    <span class="rc-guide-label">ON THIS PAGE</span>
    @foreach($guideSections as $section)
    <a href="#guide-section-{{ $loop->index }}">{{ $section['heading'] }}</a>
    @endforeach
    <a class="rc-back-tool" href="#calculator-tool">↑ Back to calculator</a>
  </nav>
  <article class="rc-guide" aria-label="Calculator guide">
    @foreach($guideSections as $section)
    <?php
      $heading = strtolower($section['heading']);
      $kind = (str_contains($heading, 'frequently asked') || str_starts_with($heading, 'questions about') || str_starts_with($heading, 'common questions')) || $heading === 'faq' || $heading === 'faqs' ? 'faq' : (str_starts_with($heading, 'example') ? 'example' : (str_contains($heading, 'formula') || str_contains($heading, 'methodology') ? 'formula' : (str_contains($heading, 'how to') ? 'steps' : 'text')));
      if ($heading === 'references and further reading') $kind = 'references';
      $blocks = preg_split('/\R\s*\R/u', trim($section['body']), -1, PREG_SPLIT_NO_EMPTY);
    ?>
    <section class="rc-guide-section rc-guide-{{ $kind }}" id="guide-section-{{ $loop->index }}">
      <h2>{{ $section['heading'] }}</h2>
      @foreach($blocks as $block)
        <?php $lines = preg_split('/\R/u', $block); ?>
        <?php /* RapidCalc FAQ V12.1: keep content escaped; accept question + answer on one or multiple lines. */
          $faqMatch=[];
          $hasFaqAnswer=$kind === 'faq' && preg_match('/^(.{1,500}?\?)[\s]+(\S.*)$/us', trim($block), $faqMatch) === 1;
        ?>
        {{-- CalculatorGrove verified reference rendering --}}
        @if($kind === 'references')
          <?php $referenceParts = preg_split('/\R/u', trim($block), 2); $referenceUrl = trim($referenceParts[1] ?? ''); ?>
          @if(count($referenceParts) === 2 && str_starts_with($referenceUrl, 'https://') && filter_var($referenceUrl, FILTER_VALIDATE_URL))
            <p><a href="{{ $referenceUrl }}" target="_blank" rel="noopener noreferrer">{{ trim($referenceParts[0]) }}</a></p>
          @else
            <p>{{ $block }}</p>
          @endif
        @elseif($hasFaqAnswer)
          <details class="rc-faq"><summary>{{ trim($faqMatch[1]) }}</summary><div><p>{{ trim($faqMatch[2]) }}</p></div></details>
        @elseif($kind === 'steps' && count($lines) > 0 && count(array_filter($lines, fn ($line) => preg_match('/^\d+[.)]\s+/', trim($line)))) === count($lines))
          <ol class="rc-steps">@foreach($lines as $line)<li>{{ preg_replace('/^\d+[.)]\s+/', '', trim($line)) }}</li>@endforeach</ol>
        @else
          <p @class(['rc-formula-note' => $kind === 'formula' && $loop->first])>{{ $block }}</p>
        @endif
      @endforeach
    </section>
    @if($loop->index===1 && count($guideSections)>=4) @include('components.rapidcalc-ad',['placement'=>'calculator_content']) @endif
    @endforeach
    <a class="rc-explore" href="{{ route('rapidcalc.home') }}#calculators">Explore all calculators <span aria-hidden="true">→</span></a>
  </article>
</div>
