@extends('info.layout')
@section('info-title','Terms of use')
@section('info-summary','Guidelines and conditions for using CalculatorGrove’s calculators, learning resources and support services.')
@section('info-toc')
    <a href="#using-calculatorgrove">Using CalculatorGrove</a>
    <a href="#permitted-and-responsible-use">Permitted and responsible use</a>
    <a href="#calculations-and-reliance-on-results">Calculations and reliance on results</a>
    <a href="#website-content-and-attribution">Website content and attribution</a>
    <a href="#feedback-submissions-and-privacy">Feedback, submissions and privacy</a>
    <a href="#advertising-and-external-services">Advertising and external services</a>
    <a href="#availability-changes-and-contact">Availability, changes and contact</a>
@endsection
@section('info-body')
<section id="using-calculatorgrove">
    <h2>Using CalculatorGrove</h2>
    <p>These terms describe the intended conditions of use for the public website at calculatorgrove.com, including its calculators, converters, guides, blog and feedback forms. CalculatorGrove is designed to help visitors perform general numerical tasks and understand calculation methods. The public tools can be used without creating an account. If a feature has separate instructions or limitations, read those alongside the information on this page.</p>
    <p>Visitors should use the website responsibly and in accordance with applicable law. If you have questions about how a feature is intended to be used, please <a href="{{ route('rapidcalc.support.contact') }}">contact the CalculatorGrove team</a>.</p>
</section>
<section id="permitted-and-responsible-use">
    <h2>Permitted and responsible use</h2>
    <p>You may use the public calculators for ordinary personal, educational and professional estimation purposes, subject to the limitations explained for each tool. You are welcome to share links to relevant public pages or use ordinary mathematical results in your own work. The website is not intended to be used to interfere with another person's access or to evade restrictions protecting its systems.</p>
    <p>Please do not attempt unauthorized access to administration areas, introduce malicious software, overwhelm the website with automated requests or submit fraudulent, abusive or harmful material through feedback forms. Respect measures used to protect website security and availability. If you need substantial automated access, contact the team to discuss whether it can be supported.</p>
</section>
<section id="calculations-and-reliance-on-results">
    <h2>Calculations and reliance on results</h2>
    <p>CalculatorGrove provides general information and illustrative calculations. Users are responsible for checking whether the selected tool, inputs, assumptions, units and calculation method fit their particular question. Some results may be rounded or depend on simplified conditions. We do not promise that every result is error-free, continuously available or appropriate for every use.</p>
    <p>Important financial, legal, medical, construction or safety-related decisions can require information and expertise beyond a public calculator. Obtain relevant official or professional guidance where needed. Our <a href="{{ route('cg.info.disclaimer') }}">disclaimer</a> explains these limitations in more detail. Nothing in this notice is intended to remove rights or protections that cannot lawfully be excluded.</p>
</section>
<section id="website-content-and-attribution">
    <h2>Website content and attribution</h2>
    <p>The website contains original explanations, visual design and software, alongside standard formulas, data and references from other sources. Rights in third-party materials remain with their respective owners. Ordinary mathematical concepts and the numerical output of a calculation are distinct from the site's particular presentation or implementation.</p>
    <p>Sharing a link to a public page is encouraged. If you want to reproduce substantial editorial text, branding, artwork or software beyond what is permitted by applicable law or a relevant license, seek permission from the rights holder. Do not present CalculatorGrove’s content or identity in a misleading manner or claim a contribution you did not make.</p>
</section>
<section id="feedback-submissions-and-privacy">
    <h2>Feedback, submissions and privacy</h2>
    <p>The contact and bug-report forms are intended for genuine enquiries, suggestions and descriptions of problems. By submitting a message, you ask the team to receive and handle the information for the purpose of responding, investigating or considering the suggestion. Use representative calculation values rather than sensitive personal information whenever possible.</p>
    <p>Information handling is explained in our <a href="{{ route('cg.info.privacy') }}">privacy policy</a>. Do not submit another person's confidential information without appropriate authority. We do not guarantee a particular response time or promise to implement every suggested improvement.</p>
</section>
<section id="advertising-and-external-services">
    <h2>Advertising and external services</h2>
    <p>Advertising may be introduced to support the operation of the public website. Advertisements and external links may bring visitors to third-party products or services. Their terms, privacy policies and offers are separate from CalculatorGrove's information. An advertisement or link is not a guarantee that a product or service is appropriate for you.</p>
</section>
<section id="availability-changes-and-contact">
    <h2>Availability, changes and contact</h2>
    <p>Website features and explanations may be changed, corrected or temporarily unavailable for maintenance. These terms may be revised as the service or its applicable requirements change. The current version will be available here. If you notice an incorrect result, broken page or unclear condition, submit a <a href="{{ route('rapidcalc.support.bug') }}">bug report</a> or send a <a href="{{ route('rapidcalc.support.contact') }}">general enquiry</a>.</p>
</section>
@endsection
