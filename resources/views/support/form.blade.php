@extends('layouts.rapidcalc')
@php($seoTitle=($kind==='bug'?'Report a Bug':'Contact Us').' | CalculatorGrove')
@php($seoDescription=$kind==='bug'?'Report a calculator error, incorrect result or usability problem.':'Contact CalculatorGrove with a question, suggestion or feedback.')
@section('content')
<section class="shell rc-support-page"><nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a> / <span>{{ $kind==='bug'?'Report a bug':'Contact us' }}</span></nav><header><span class="eyebrow">CALCULATORGROVE SUPPORT</span><h1>{{ $kind==='bug'?'Report a bug':'Contact us' }}</h1><p>{{ $kind==='bug'?'Tell us what went wrong so we can investigate.':'Have a question, suggestion or calculator request? Send us a message.' }}</p></header>
@if(session('support_received'))<div class="rc-support-success" role="status">{{ session('support_received') }}<p>We will review your submission. A response time is not guaranteed.</p></div>@endif
@if($errors->any())<div class="rc-support-errors" role="alert"><strong>Please check the form</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="rc-support-form" method="post" action="{{ route('rapidcalc.support.'.$kind.'.store') }}">@csrf
<div class="rc-support-grid"><label>Name <input name="name" autocomplete="name" maxlength="100" required value="{{ old('name') }}"></label><label>Email {{ $kind==='bug'?'(optional)':'' }}<input type="email" name="email" autocomplete="email" maxlength="254" @required($kind==='contact') value="{{ old('email') }}"></label></div>
<label>Subject <input name="subject" maxlength="160" required value="{{ old('subject') }}"></label>
@if($kind==='bug')<label>Calculator path or URL <input name="page_path" maxlength="1500" placeholder="/percentage-calculator/" required value="{{ old('page_path',$pagePath) }}"></label><label>Values and units entered (optional)<textarea name="inputs" maxlength="2000" rows="3">{{ old('inputs') }}</textarea></label><div class="rc-support-grid"><label>Expected result (optional)<textarea name="expected" maxlength="2000" rows="3">{{ old('expected') }}</textarea></label><label>Actual result (optional)<textarea name="actual" maxlength="2000" rows="3">{{ old('actual') }}</textarea></label></div>@endif
<label>{{ $kind==='bug'?'What happened? Include the steps to reproduce and browser/device if useful.':'Your message' }}<textarea name="message" rows="5" minlength="10" maxlength="6000" required>{{ old('message') }}</textarea></label>
<div class="rc-support-trap" aria-hidden="true"><label>Leave this field empty<input name="company_website" tabindex="-1" autocomplete="off"></label></div>
<p class="rc-support-note">Do not include passwords, payment details, account numbers or sensitive health information. Your message and contact details are stored for the CalculatorGrove administrators to handle your request. No screenshot upload is needed.</p>
<label class="rc-support-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))><span>I agree to my submission being stored and reviewed to handle this request.</span></label>
<button type="submit" class="rc-support-submit">{{ $kind==='bug'?'Send bug report':'Send message' }}</button>
</form><p>{{ $kind==='bug'?'Have a general question?':'Found an incorrect result or website problem?' }} <a href="{{ route('rapidcalc.support.'.($kind==='bug'?'contact':'bug')) }}">{{ $kind==='bug'?'Contact us':'Report a bug' }} →</a></p></section>
@endsection
