@extends('info.layout')
@section('info-title','About CalculatorGrove')
@section('info-summary','Free calculators, practical explanations and a clearer understanding of the numbers behind everyday decisions.')
@section('info-toc')
    <a href="#our-purpose">Our purpose</a>
    <a href="#explore-more-than-500-calculators">Explore more than 500 calculators</a>
    <a href="#how-we-approach-calculator-accuracy">How we approach calculator accuracy</a>
    <a href="#who-maintains-calculatorgrove">Who maintains CalculatorGrove?</a>
    <a href="#learning-beyond-the-result">Learning beyond the result</a>
    <a href="#how-the-website-is-supported">How the website is supported</a>
    <a href="#help-us-make-the-tools-better">Help us make the tools better</a>
@endsection
@section('info-body')
<section id="our-purpose">
    <h2>Our purpose</h2>
    <p>CalculatorGrove is an online collection of calculators, converters and learning resources. Our goal is to make everyday calculations easier to perform and easier to understand, whether you are checking a percentage, comparing quantities, estimating a future expense or working through a school assignment.</p>
    <p>Numbers are useful when their meaning is clear. A result by itself may not tell you which formula was used, what assumptions are involved or how changes in the inputs affect the answer. We aim to pair practical tools with explanations so that visitors can understand the method and decide whether the result fits their question.</p>
</section>
<section id="explore-more-than-500-calculators">
    <h2>Explore more than 500 calculators</h2>
    <p>Our library covers eight main subject areas. Each area brings together tools with a shared purpose, making it easier to discover the calculator you need without knowing its exact name.</p>
    <ul>
        <li><a href="{{ url('/finance/') }}">Finance:</a> understand borrowing costs, payment schedules and other financial estimates.</li>
        <li><a href="{{ url('/math/') }}">Mathematics:</a> work with percentages, geometry, equations, ratios and statistical concepts.</li>
        <li><a href="{{ url('/everyday/') }}">Everyday life:</a> calculate ages, dates, times and quantities for daily activities.</li>
        <li><a href="{{ url('/construction/') }}">Construction:</a> estimate material quantities, dimensions and project measurements.</li>
        <li><a href="{{ url('/converters/') }}">Converters:</a> translate measurements between different units and systems.</li>
        <li><a href="{{ url('/science/') }}">Science:</a> explore equations and relationships used in physics, chemistry and related topics.</li>
        <li><a href="{{ url('/sports/') }}">Sports:</a> calculate performance, pace and other useful sporting measures.</li>
        <li><a href="{{ url('/health/') }}">Health and fitness:</a> explore general numerical estimates with the limitations explained.</li>
    </ul>
    <p>The public calculators are available without creating an account. Start at the <a href="{{ route('rapidcalc.home') }}#calculators">calculator directory</a> or use the categories above.</p>
</section>
<section id="how-we-approach-calculator-accuracy">
    <h2>How we approach calculator accuracy</h2>
    <p>Useful tools begin with a clearly defined calculation. Our intended development and review process includes identifying the appropriate formula, making sure the units are consistent, checking example inputs and comparing the expected output against the calculator. We aim to explain assumptions and limitations where they matter.</p>
    <p>Some answers, such as a direct unit conversion, follow a defined relationship. Others, such as borrowing costs or material estimates, depend on the conditions entered by the user. Results may also be rounded for display. Review the inputs and assumptions before applying an answer to an important decision.</p>
    <p>We welcome reports of incorrect results. A report containing the tool name, input values and expected outcome can help the team investigate and reproduce an issue.</p>
</section>
<section id="who-maintains-calculatorgrove">
    <h2>Who maintains CalculatorGrove?</h2>
    <p>CalculatorGrove is maintained by the CalculatorGrove team. Our work covers calculator development, website design, content preparation and handling feedback. We aim to make the site useful for students, teachers, professionals and anyone who needs a quick calculation or a clearer explanation of a numerical concept.</p>
    <p>Where individual contributors are credited on articles, their names should reflect their actual contribution. Our <a href="{{ route('cg.info.editorial') }}">editorial policy</a> explains how we approach authorship, worked examples, source selection and corrections. We do not represent every article or calculator as independently certified by a specialist.</p>
</section>
<section id="learning-beyond-the-result">
    <h2>Learning beyond the result</h2>
    <p>A calculator can save time, but understanding the reasoning is often the greater benefit. Our <a href="{{ route('rapidcalc.guides.index') }}">guides</a> focus on methods and practical examples, while the <a href="{{ route('calculatorgrove.blog.index') }}">blog</a> explores common mistakes, comparisons and questions that deserve a more detailed explanation.</p>
    <p>Whenever possible, use the explanation and related calculator together. Try a second example with different inputs to see how the result changes.</p>
</section>
<section id="how-the-website-is-supported">
    <h2>How the website is supported</h2>
    <p>CalculatorGrove aims to keep its public tools accessible without charging visitors to perform individual calculations. Advertising may help support the ongoing operation and maintenance of the website in the future. Advertisements should be distinguishable from calculator controls and editorial content. See our <a href="{{ route('cg.info.privacy') }}">privacy policy</a> for information about potential advertising technologies and choices.</p>
</section>
<section id="help-us-make-the-tools-better">
    <h2>Help us make the tools better</h2>
    <p>We invite visitors to suggest improvements, request new calculators or point out unclear explanations. Use the <a href="{{ route('rapidcalc.support.contact') }}">contact form</a> for general questions or <a href="{{ route('rapidcalc.support.bug') }}">report a bug</a> for a specific calculation issue. Please avoid sending private or sensitive details when describing a problem.</p>
</section>
@endsection
