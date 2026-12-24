@extends('info.layout')
@section('info-title','Disclaimer')
@section('info-summary','Understand what calculator outputs can and cannot tell you.')
@section('info-body')
<section><h2>Educational and general information</h2><p>Our calculators, articles and guides are provided for learning, estimation and general information. They do not consider every individual circumstance. Results may differ from figures produced by professional software, lenders, official authorities or measurements in the field.</p></section>
<section><h2>Financial calculations</h2><p>Illustrative rates, repayment schedules, taxes and projections are not quotes, guarantees, investment recommendations or personal financial advice. Actual agreements, fees, eligibility rules and local laws can differ. Confirm important figures with the relevant provider or a qualified professional.</p></section>
<section><h2>Health, construction and other technical tools</h2><p>Health-related estimates are not diagnoses or treatment recommendations. Construction quantities are not structural designs, safety assessments or professional specifications. Check consequential measurements and decisions against appropriate professional guidance, manufacturer specifications or official rules.</p></section>
<section><h2>Precision, errors and corrections</h2><p>Rounding, selected units, assumptions and input accuracy affect results. We aim to explain the method and correct reported problems, but cannot guarantee that a tool is error-free or suited to every purpose. If you find an issue, <a href="{{ route('rapidcalc.support.bug') }}">report it here</a>.</p></section>
<section><h2>External references and advertising</h2><p>Links to other websites are provided for context. External content, offers and advertisements may change. A link or advertisement does not mean that CalculatorGrove endorses a specific product or service.</p></section>
@endsection
