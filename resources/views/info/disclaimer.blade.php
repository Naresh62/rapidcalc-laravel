@extends('info.layout')
@section('info-title','Disclaimer')
@section('info-summary','The limitations of online calculators, worked examples and information provided on CalculatorGrove.')
@section('info-toc')
    <a href="#general-educational-information">General educational information</a>
    <a href="#accuracy-units-and-assumptions">Accuracy, units and assumptions</a>
    <a href="#finance-taxes-and-payments">Finance, taxes and payments</a>
    <a href="#health-and-fitness">Health and fitness</a>
    <a href="#construction-science-and-technical-measurements">Construction, science and technical measurements</a>
    <a href="#references-advertisements-and-external-content">References, advertisements and external content</a>
    <a href="#questions-and-errors">Questions and errors</a>
@endsection
@section('info-body')
<section id="general-educational-information">
    <h2>General educational information</h2>
    <p>CalculatorGrove provides calculators, converters, guides and articles for general information, learning and numerical estimates. The website helps visitors understand mathematical relationships and compare example scenarios. It does not assess all the facts of an individual situation, and its results should not be treated as a professional recommendation, an official determination or a guarantee of a particular outcome.</p>
    <p>Before using a calculation for a significant decision, review the documented method and confirm that it applies to your circumstances.</p>
</section>
<section id="accuracy-units-and-assumptions">
    <h2>Accuracy, units and assumptions</h2>
    <p>We aim to present useful calculations and clear explanations. Nevertheless, software errors, incorrect assumptions, ambiguous inputs, rounding and unit differences can affect the result. A calculation may apply only to a specific period, jurisdiction, measurement system or set of conditions. When a result appears unusual, verify the inputs, units and assumptions and compare it with an appropriate reference.</p>
    <p>Some tools show estimated or illustrative values rather than measured data. Display rounding may also mean that a rounded answer differs slightly from another calculation using greater precision.</p>
</section>
<section id="finance-taxes-and-payments">
    <h2>Finance, taxes and payments</h2>
    <p>Financial tools may illustrate interest, instalments, savings, taxes or hypothetical investment scenarios. They are not offers from a lender, tax assessments or personalized financial, investment or legal advice. Actual rates, fees, taxes, product terms and eligibility can differ from the assumptions used by a calculator.</p>
    <p>Confirm important numbers against the actual agreement or relevant official information, and consult an appropriately qualified professional when a decision depends on your individual financial circumstances.</p>
</section>
<section id="health-and-fitness">
    <h2>Health and fitness</h2>
    <p>General health and fitness estimates cannot account for every person's age, health history, clinical circumstances or physical condition. They are not intended to diagnose illness, establish a treatment plan or replace care from a qualified healthcare professional. If you have a health concern or need an individualized assessment, seek appropriate medical guidance rather than relying solely on an online calculation.</p>
</section>
<section id="construction-science-and-technical-measurements">
    <h2>Construction, science and technical measurements</h2>
    <p>Material quantity calculations and physical estimates can assist preliminary planning. They are not engineering designs, structural approvals, safety determinations or manufacturer instructions. Real projects may involve tolerances, site conditions, wastage, installation requirements and local standards that the calculator cannot predict.</p>
    <p>Verify safety-related measurements, materials and design decisions using appropriate specifications, professional assessments and applicable requirements.</p>
</section>
<section id="references-advertisements-and-external-content">
    <h2>References, advertisements and external content</h2>
    <p>Articles may cite external materials to explain a method or provide additional context. External sources, offers and services can change after publication. Advertising, if introduced, is separate from editorial advice and does not by itself indicate that CalculatorGrove has evaluated or endorsed a product or service.</p>
</section>
<section id="questions-and-errors">
    <h2>Questions and errors</h2>
    <p>If a calculator result differs from a trusted reference or a worked example, please <a href="{{ route('rapidcalc.support.bug') }}">report the issue</a> with non-sensitive example values and units. The <a href="{{ route('cg.info.editorial') }}">editorial policy</a> explains our approach to corrections. For other concerns, use the <a href="{{ route('rapidcalc.support.contact') }}">contact form</a>.</p>
</section>
@endsection
