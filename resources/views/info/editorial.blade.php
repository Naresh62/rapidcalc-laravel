@extends('info.layout')
@section('info-title','Editorial policy')
@section('info-summary','Our approach to developing useful calculators, preparing responsible explanations, crediting contributors and reviewing corrections.')
@section('info-toc')
    <a href="#our-editorial-purpose">Our editorial purpose</a>
    <a href="#developing-and-reviewing-calculators">Developing and reviewing calculators</a>
    <a href="#guides-tutorials-and-articles">Guides, tutorials and articles</a>
    <a href="#research-and-evidence">Research and evidence</a>
    <a href="#authorship-attribution-and-tools">Authorship, attribution and tools</a>
    <a href="#corrections-and-updates">Corrections and updates</a>
    <a href="#advertising-and-editorial-decisions">Advertising and editorial decisions</a>
@endsection
@section('info-body')
<section id="our-editorial-purpose">
    <h2>Our editorial purpose</h2>
    <p>CalculatorGrove aims to publish tools and explanations that help visitors answer a specific numerical question. Content should clarify a formula, demonstrate a method, compare meaningful scenarios or explain a result's limitations. It should be understandable to the intended reader and relevant to the associated calculation.</p>
    <p>We do not aim to increase article length simply to meet an arbitrary word count. A short explanation is appropriate when the method is simple; more detailed treatment is useful when assumptions, examples or comparisons make a difference.</p>
</section>
<section id="developing-and-reviewing-calculators">
    <h2>Developing and reviewing calculators</h2>
    <p>Our intended development workflow begins by defining the problem and selecting the appropriate method. We aim to check the meaning of each input, the required units, the relationship used to produce the answer and the format in which the result is displayed. Where relevant, the explanation should identify assumptions and clarify the distinction between an estimate and an exact mathematical relationship.</p>
    <p>Useful review checks include comparing one or more independently worked examples with the displayed output, checking how the tool responds to ordinary and boundary values, and verifying that incompatible units or unsuitable inputs are handled appropriately. A calculation can still contain an error despite these checks; we encourage feedback and do not claim that every tool has received independent professional certification.</p>
</section>
<section id="guides-tutorials-and-articles">
    <h2>Guides, tutorials and articles</h2>
    <p>Guides focus on learning a process, understanding its steps and applying it to a practical question. Blog articles should provide additional value, such as comparing two approaches, explaining a common misconception or showing how a change in assumptions affects the answer.</p>
    <p>When using examples, authors should make the inputs, calculation and interpretation clear enough for readers to reproduce the result. Examples should not present hypothetical outcomes as actual quotes, measurements or observed results. Links to calculators should point to relevant published tools.</p>
</section>
<section id="research-and-evidence">
    <h2>Research and evidence</h2>
    <p>Authors should use appropriate reliable sources for factual or technical claims, especially when discussing financial rules, health topics, local standards or information that changes over time. Prefer primary sources where suitable, such as official documentation, standards organizations or authoritative educational resources. Cite relevant sources when they help readers verify important claims.</p>
    <p>Original explanations should not copy another website's material merely to increase content volume. Measurements, rules or assumptions that depend on a region or date should be identified when they materially change the calculation.</p>
</section>
<section id="authorship-attribution-and-tools">
    <h2>Authorship, attribution and tools</h2>
    <p>Articles may be credited to an actual contributor or the CalculatorGrove team, depending on how they were prepared. Information about a named contributor should reflect their genuine role. A byline is not evidence of a professional qualification, independent review or certification unless that claim is specifically supported.</p>
    <p>Software and writing tools may assist with drafting, organizing, testing or formatting material. Contributors should check generated explanations, computations and references before publication. Responsibility for deciding whether content is suitable to publish remains with the people managing the website.</p>
</section>
<section id="corrections-and-updates">
    <h2>Corrections and updates</h2>
    <p>When an error is identified, the appropriate response may involve correcting an explanation, updating the calculator implementation or clarifying its limitations. Users can help by providing the page address, example values, expected outcome and a relevant reference where available.</p>
    <p>Changes should be reflected honestly in article dates and attribution where applicable. We welcome <a href="{{ route('rapidcalc.support.bug') }}">bug reports</a> and <a href="{{ route('rapidcalc.support.contact') }}">editorial feedback</a>.</p>
</section>
<section id="advertising-and-editorial-decisions">
    <h2>Advertising and editorial decisions</h2>
    <p>Advertising may support the cost of maintaining the website. The intended editorial standard is to select methods, examples and topics according to their relevance to visitors, rather than alter an answer to favor an advertiser. Advertising should not be confused with calculation inputs or instructions.</p>
    <p>For further information, read <a href="{{ route('cg.info.about') }}">About CalculatorGrove</a> and our <a href="{{ route('cg.info.disclaimer') }}">disclaimer</a>.</p>
</section>
@endsection
